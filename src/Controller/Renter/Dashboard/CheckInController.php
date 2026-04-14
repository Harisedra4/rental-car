<?php

namespace App\Controller\Renter\Dashboard;


use App\Entity\TermsConditions\Terms;
use App\Form\Renter\OnlineCheckinFormType;
use App\Model\Booking\RegularBookingInfo;
use App\Service\Booking\MergedBookingService;
use App\Service\Booking\RetrieveBookingManager;
use App\Service\Booking\Resolver\PickupProcessorResolver;
use App\Service\Booking\SaveBookingManager;
use Psr\Log\LoggerInterface;
use Symfony\Bridge\Twig\Mime\TemplatedEmail;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Session\SessionInterface;
use Symfony\Component\Mailer\Exception\TransportExceptionInterface;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Core\Security;

class CheckInController extends AbstractController
{

    /**
     * @var RetrieveBookingManager $retrieveBookingManager
     */
    protected $retrieveBookingManager;

    /**
     * @var SaveBookingManager $saveBookingManager
     */
    protected $saveBookingManager;

    /**
     * @var PickupProcessorResolver $pickupProcessorResolver
     */
    protected $pickupProcessorResolver;

    /**
     * @var MergedBookingService
     */
    private $mergedBookingService;

    /**
     * @var string
     */
    private $fromAddress;

    public function __construct(
        RetrieveBookingManager $retrieveBookingManager,
        SaveBookingManager     $saveBookingManager,
        PickupProcessorResolver $pickupProcessorResolver,
        MergedBookingService $mergedBookingService,
        string $fromAddress
    ) {
        $this->retrieveBookingManager = $retrieveBookingManager;
        $this->saveBookingManager = $saveBookingManager;
        $this->pickupProcessorResolver = $pickupProcessorResolver;
        $this->mergedBookingService = $mergedBookingService;
        $this->fromAddress = $fromAddress;
    }

    /**
     * @Route("/renter/checkin", name="renter_dashboard")
     *
     * @param Security $security
     * @param Request $request
     * @param SessionInterface $session
     * @return Response
     * @throws \Exception
     */
    public function indexAction(
        Security $security,
        Request $request
    ) {
        list($formData, $booking) = $this->retrieveBookingManager->getBookingForForm($security->getUser()->getBookingReference());
//
        $bookingInfo = $this->mergedBookingService->getBookingInfo($security->getUser()->getBookingReference());
        $hasExtraDriver = $bookingInfo->hasExtraDriver();
        $form = $this->createForm(OnlineCheckinFormType::class, $formData, [
            'action' => $this->generateUrl('renter_dashboard'),
            'extraDriver' => $hasExtraDriver
        ]);

        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {

            $this->pickupProcessorResolver->process(
                $bookingInfo,
                $form->getData()
            );

            /**
             * Store attachments for driver 1
             */
            if (!empty($form->get('driver_1_attachments_passport')->getData())) {
                $this->saveBookingManager->saveAttachments(
                    $bookingInfo->getReference(),
                    $form->get('driver_1_attachments_passport')->getData(),
                    1,
                    SaveBookingManager::UPLOAD_PASSPORT
                );
            }

            if (!empty($form->get('driver_1_attachments_liscense')->getData())) {
                $this->saveBookingManager->saveAttachments(
                    $bookingInfo->getReference(),
                    $form->get('driver_1_attachments_liscense')->getData(),
                    1,
                    SaveBookingManager::UPLOAD_DRIVING_LISCENSE
                );
            }

            /**
             * Store attachments for driver 2
             */
            if ($hasExtraDriver) {
                if (!empty($form->get('driver_2_attachments_passport')->getData())) {
                    $this->saveBookingManager->saveAttachments(
                        $bookingInfo->getReference(),
                        $form->get('driver_2_attachments_passport')->getData(),
                        2,
                        SaveBookingManager::UPLOAD_PASSPORT
                    );
                }

                if (!empty($form->get('driver_2_attachments_liscense')->getData())) {
                    $this->saveBookingManager->saveAttachments(
                        $bookingInfo->getReference(),
                        $form->get('driver_2_attachments_liscense')->getData(),
                        2,
                        SaveBookingManager::UPLOAD_DRIVING_LISCENSE
                    );
                }
            }

           $this->addFlash('checkin-success', 'Checkin confirmation successful');

           return $this->redirectToRoute('renter_checkin_success', [
                'bookingRef' => $security->getUser()->getBookingReference()
           ]);
        }

        /**
         * Get Terms for agreement
         */
        $terms = $this->getDoctrine()->getRepository(Terms::class)->findAll();

        /**
         * Get drivers attachments
         */
        $attachments = [];
        $attachments['driver1'] = $this->retrieveBookingManager->getAttachments($security->getUser()->getBookingReference());
        if ($hasExtraDriver) {
            $attachments['driver2'] = $this->retrieveBookingManager->getAttachments($security->getUser()->getBookingReference(), 2);
        }

        return $this->render('renter/page/dashboard/index.html.twig', [
            'booking' => $bookingInfo,
            'attachments' => $attachments,
            'form'    => $form->createView(),
            'terms' => $terms
        ]);
    }

    /**
     * @Route("/renter/checkin/{bookingRef}/success", name="renter_checkin_success")
     *
     */
    public function successAction(
        SessionInterface $session,
        MailerInterface $mailer,
        LoggerInterface $logger,
        $bookingRef
    ) {
        if (!$session->getFlashBag()->has('checkin-success')) {
            return $this->redirectToRoute('renter_logout');
        }

        $session->getFlashBag()->get('checkin-success');

        $bookingInfo = $this->mergedBookingService->getBookingInfo($bookingRef);

        $email = (new TemplatedEmail())
            ->from($this->fromAddress)
            ->to($bookingInfo->getRenter()->getEmail())
            ->addCc($this->fromAddress)
            ->subject(sprintf('Online Checkin for booking reference %s', $bookingRef))
            ->htmlTemplate('renter/email/online-checkin.html.twig')
            ->context([
                'booking' => $bookingInfo
            ])
        ;

        try {
            $mailer->send($email);
        }catch (TransportExceptionInterface $exception) {
            $logger->error(sprintf('Error sending mail for reference %s with error {%s}', $bookingRef, $exception->getMessage()));
        }

        return $this->render('renter/page/dashboard/success.html.twig');
    }
}
