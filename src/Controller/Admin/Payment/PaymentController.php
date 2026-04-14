<?php

namespace App\Controller\Admin\Payment;


use App\Entity\Booking\Booking;
use App\Entity\Payment\InsuranceDeposit;
use App\Entity\Payment\Payment;
use App\Entity\PaymentLink;
use App\Form\Payment\PaymentType;
use App\Repository\Payment\InsuranceDepositRepository;
use App\Repository\PaymentLinkRepository;
use App\Service\Booking\MergedBookingService;
use App\Service\Booking\RetrieveBookingManager;
use App\Service\Payment\ImportLegacyPaymentManager;
use App\Service\Payment\PaymentByCardService;
use App\Service\Payment\PaymentManager;
use App\Service\Payment\PaymentValidatorResolver;
use Doctrine\ORM\EntityManagerInterface;
use Exception;
use Ramsey\Uuid\Uuid;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use App\Constant\BookingStatus;

class PaymentController extends AbstractController
{
    /**
     * @var ImportLegacyPaymentManager $importLegacyPaymentManager
     */
    protected $importLegacyPaymentManager;

    /**
     * @var RetrieveBookingManager $retrieveBookingManager
     */
    protected $retrieveBookingManager;

    /**
     * @var PaymentManager $paymentManager
     */
    protected $paymentManager;

    /**
     * @var EntityManagerInterface $entityManager
     */
    protected $entityManager;
    /**
     * @var MergedBookingService
     */
    private $mergedBookingService;
    /**
     * @var PaymentValidatorResolver
     */
    private $paymentValidatorResolver;

    /**
     * @var InsuranceDepositRepository
     */
    private $insuranceDepositRepository;

    /**
     * @var PaymentLinkRepository
     */

    private $paymentLinkRepository;



    /**
     * @var PaymentByCardService
     */
    private $paymentByCardService;

    /**
     * PaymentController constructor.
     *
     * @param EntityManagerInterface $entityManager
     * @param RetrieveBookingManager $retrieveBookingManager
     * @param ImportLegacyPaymentManager $importLegacyPaymentManager
     * @param PaymentManager $paymentManager
     * @param MergedBookingService $mergedBookingService
     * @param PaymentValidatorResolver $paymentValidatorResolver
     * @param InsuranceDepositRepository $insuranceDepositRepository
     * @param PaymentLinkRepository $paymentLinkRepository
     * @param PaymentByCardService $paymentByCardService
     */
    public function __construct(
        EntityManagerInterface     $entityManager,
        RetrieveBookingManager     $retrieveBookingManager,
        ImportLegacyPaymentManager $importLegacyPaymentManager,
        PaymentManager             $paymentManager,
        MergedBookingService $mergedBookingService,
        PaymentValidatorResolver $paymentValidatorResolver,
        InsuranceDepositRepository $insuranceDepositRepository,
        PaymentLinkRepository      $paymentLinkRepository,
        PaymentByCardService $paymentByCardService
    ) {
        $this->entityManager          = $entityManager;
        $this->retrieveBookingManager = $retrieveBookingManager;
        $this->importLegacyPaymentManager = $importLegacyPaymentManager;
        $this->paymentManager = $paymentManager;
        $this->mergedBookingService = $mergedBookingService;
        $this->paymentValidatorResolver = $paymentValidatorResolver;
        $this->insuranceDepositRepository = $insuranceDepositRepository;
        $this->paymentLinkRepository = $paymentLinkRepository;
        $this->paymentByCardService = $paymentByCardService;
    }

    /**
     * @Route("/booking/{bookingRef}/payment/create", name="admin_payment_create")
     *
     * @param $bookingRef
     * @param Request $request
     * @return RedirectResponse|Response
     */
    public function createAction($bookingRef, Request $request)
    {
        $bookingInfo = $this->mergedBookingService->getBookingInfo($bookingRef);
        $validator = $this->paymentValidatorResolver->getValidator($bookingInfo);

        try {
            $validator->isReadyForPayment($bookingInfo);
        } catch (Exception $e) {
            $this->addFlash('error', $e->getMessage());
            $referer = $request->headers->get('referer');
            return $this->redirect($referer ?? $this->generateUrl('admin_planning_list'));
        }

        $booking = $bookingInfo->getCommonBooking();
        $billing = $bookingInfo->getBooking()->getBilling();


        /**
         * Redirect to update if payment already created
         */
        if (!$request->isMethod('POST') && !is_null($booking->getPayment())) {
            return $this->redirectToRoute('admin_payment_edit', ['bookingRef' => $bookingRef]);
        }

          // Récupérer l'InsuranceDeposit existant
        $insuranceDeposit = $this->insuranceDepositRepository
            ->findOneBy(['bookingRef' => $bookingRef]);

        // Récupérer le montant venant du billing
        $billingDeposit = $billing ? $billing->getInsuranceDeposit() : null;

        // Si l'objet n'existe pas, on le crée
        if (!$insuranceDeposit) {
            $insuranceDeposit = new InsuranceDeposit();
            $insuranceDeposit->setBookingRef($bookingRef);
        }


        $payment = $this->paymentManager->initialisePayment($bookingInfo);
        $form = $this->createForm(PaymentType::class, $payment);

        $form->get('insuranceDeposit')->setData($insuranceDeposit);

        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            /** @var InsuranceDeposit $insuranceDepositData */
            $insuranceDepositData = $form->get('insuranceDeposit')->getData();

            $this->handleInsuranceDeposit($insuranceDepositData, $bookingRef);
            $this->entityManager->flush();

            $this->addFlash('success', 'Payment update was successful');

            if($bookingInfo->getBookingStatus() !== BookingStatus::STATUS_CHECKED_IN) {
                $this->generateAndSavePaymentLink($payment,$insuranceDepositData,$bookingRef);
            }


            return $this->redirectToRoute('admin_bookings_view', [
                'bookingRef' => $bookingRef,
                'tab' => 'agreement'
            ]);
        }

        return $this->render('admin/page/payment/edit.html.twig', [
            'form'    => $form->createView(),
            'payment' => $payment,
            'booking' => $booking,
            'insuranceDeposit' => $insuranceDeposit,
            'billingDeposit' => $billingDeposit,
            'bookingInfo' => $bookingInfo
        ]);
    }

    /**
     * @Route("/booking/{bookingRef}/payment/edit", name="admin_payment_edit")
     *
     * @param $bookingRef
     * @param Request $request
     * @return RedirectResponse|Response
     */
    public function editAction($bookingRef, Request $request)
    {
        $bookingInfo = $this->mergedBookingService->getBookingInfo($bookingRef);
        $validator = $this->paymentValidatorResolver->getValidator($bookingInfo);
        $billing = $bookingInfo->getBooking()->getBilling();
        $billingDeposit = $billing ? $billing->getInsuranceDeposit() : null;


        try {
            $validator->isReadyForPayment($bookingInfo);
        } catch (Exception $e) {
            $this->addFlash('error', $e->getMessage());
            $referer = $request->headers->get('referer');
            return $this->redirect($referer ?? $this->generateUrl('admin_planning_list'));
        }

        /**
         * @var Booking $booking
         */
        $booking = $bookingInfo->getCommonBooking();

        /**
         * Redirect to create if payment not yet created
         */
        if (is_null($booking->getPayment())) {
            return $this->redirectToRoute('admin_payment_create', ['bookingRef' => $bookingRef]);
        }
        /**
         * Get payment
         *
         * @var Payment $payment
         */
        $payment = $booking->getPayment();

        $form = $this->createForm(PaymentType::class, $payment);

        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            /** @var InsuranceDeposit $insuranceDepositData */
            $insuranceDepositData = $form->get('insuranceDeposit')->getData();

            $this->handleInsuranceDeposit($insuranceDepositData, $bookingRef);
            $this->entityManager->flush();

            $this->addFlash('success', 'Payment update was successful');
            if($bookingInfo->getBookingStatus() !== BookingStatus::STATUS_CHECKED_IN) {
                $this->generateAndSavePaymentLink($payment,$insuranceDepositData,$bookingRef);
            }


            return $this->redirectToRoute('admin_bookings_view', [
                'bookingRef' => $bookingRef,
                'tab' => 'agreement'
            ]);
        }

        $insuranceDeposit = $this->loadInsuranceDepositForForm($bookingRef);
        $form->get('insuranceDeposit')->setData($insuranceDeposit);

        return $this->render('admin/page/payment/edit.html.twig', [
            'form'    => $form->createView(),
            'payment' => $payment,
            'booking' => $booking,
            'insuranceDeposit' => $insuranceDeposit,
            'billingDeposit' => $billingDeposit,
            'bookingInfo' => $bookingInfo
        ]);
    }
        /**
     * Load InsuranceDeposit for form (convert amounts from cents to decimal)
     */
     private function loadInsuranceDepositForForm(string $bookingRef): InsuranceDeposit
    {
        $insuranceDeposit = $this->insuranceDepositRepository
            ->findOneBy(['bookingRef' => $bookingRef]);

        if (!$insuranceDeposit) {
            $insuranceDeposit = new InsuranceDeposit();
            $insuranceDeposit->setBookingRef($bookingRef);
        }

        return $insuranceDeposit;
    }


    /**
     * Handle InsuranceDeposit form submission
     */
    private function handleInsuranceDeposit(InsuranceDeposit $insuranceDepositData, string $bookingRef): void
    {
            // Find or create InsuranceDeposit
            $insuranceDeposit = $this->insuranceDepositRepository->findOneBy(['bookingRef' => $bookingRef]);

            if (!$insuranceDeposit) {
                $insuranceDeposit = new InsuranceDeposit();
                $insuranceDeposit->setBookingRef($bookingRef);
            }

            // Update fields - values are stored directly as decimals (no conversion)
            $insuranceDeposit->setIsClaimed($insuranceDepositData->getIsClaimed() ?? false);

            $claimedAmount = $insuranceDepositData->getClaimedAmount();
            $insuranceDeposit->setClaimedAmount($claimedAmount ? $claimedAmount : null);


            $insuranceDeposit->setPaymentMethod($insuranceDepositData->getPaymentMethod() ?? false);
            $preAuth = $insuranceDepositData->getPreAuthorisedAmmount();
            $insuranceDeposit->setPreAuthorisedAmmount($preAuth ? $preAuth : null);
            $released = $insuranceDepositData->getReleasedAmount();
            $insuranceDeposit->setReleasedAmount($released ? $released : null);

            $this->entityManager->persist($insuranceDeposit);
    }
    private function generateAndSavePaymentLink (Payment $payment,InsuranceDeposit $insuranceDepositData,string $bookingRef)
    {
        $onlineAmount = ($payment->getPaymentMethod() === 'online' && $payment->getPaymentAmount())
            ? $payment->getPaymentAmount()
            : 0;

        $result = $this->paymentByCardService->createPaymentByCardAction($onlineAmount, $insuranceDepositData->getPaymentMethod() ?? '', intval($insuranceDepositData->getPreAuthorisedAmmount()), $bookingRef);
        $linkPayment = $result['linkPayment'];
        $linkPreAuth = $result['linkPreAuth'];
        $mobipaidPaymentAmount = $result['mobipaidPaymentAmount'];
        $mobipaidPreAuthAmount = $result['mobipaidPreAuthAmount'];
        $paymentLink = $this->paymentLinkRepository->findOneBy([
            'bookingRef' => $bookingRef
        ]);

        if (!$paymentLink) {
            $paymentLink = new PaymentLink();
            $paymentLink->setBookingRef($bookingRef);
        }
        if ($linkPayment) {
            $paymentLink
                ->setUuid(Uuid::uuid4()->toString())
                ->setMobipaidPaymentLink($linkPayment)
                ->setMobipaidPaymentAmount($mobipaidPaymentAmount);
            $this->entityManager->persist($paymentLink);
            $this->entityManager->flush();

        }
        if ($linkPreAuth) {
            $paymentLink
                ->setUuid(Uuid::uuid4()->toString())
                ->setMobipaidInsurancePreAthLink($linkPreAuth)
                ->setMobipaidPreAuthAmount($mobipaidPreAuthAmount);
            $this->entityManager->persist($paymentLink);
            $this->entityManager->flush();
        }

    }
}
