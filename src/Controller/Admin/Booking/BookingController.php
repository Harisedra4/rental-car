<?php

namespace App\Controller\Admin\Booking;

use App\DTO\Booking\BookingUpdateDTO;
use App\DTO\Pagination\Pagination;
use App\Form\Booking\BookingEditFormType;
use App\Legacy\Entity\Car\Car;
use App\Legacy\Repository\Booking\BookingRepository;
use App\Legacy\Repository\Car\CarRepository;
use App\Repository\TermsConditions\TermsRepository;
use App\Service\Booking\MergedBookingService;
use App\Service\Booking\PaginatedBookingsManager;
use App\Service\Booking\RetrieveBookingManager;
use App\Service\Pdf\PdfGeneratorService;
use App\Service\Pdf\PdfTokenService;
use App\Service\Renter\RenterManager;
use App\Service\Terms\TermsSplitterService;
use DateTime;
use Exception;
use Psr\Log\LoggerInterface;
use Symfony\Bridge\Twig\Mime\TemplatedEmail;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Mailer\Exception\TransportExceptionInterface;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Routing\Annotation\Route;
use App\Legacy\Repository\Renter\RenterRepository as LegacyRenterRepository;
use App\Constant\BookingStatus;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use App\Repository\Payment\InsuranceDepositRepository;
use App\Service\WhatsApp\WhatsAppService;
use App\Service\Booking\Closure\BookingClosureService;
use App\Service\Booking\AgreementEmail\BookingSendAgreementEmailService;
use App\Service\Notification\BookingEditDateChangeNotificationService;
use App\Service\Notification\BookingReminderInstantNotificationService;
use App\Service\Payment\PaymentChargeableViewBuilder;

class BookingController extends AbstractController
{
    /**
     * @var PaginatedBookingsManager $paginatedBookingsManager
     */
    protected $paginatedBookingsManager;

    /**
     * @var RetrieveBookingManager $retrieveBookingManager
     */
    protected $retrieveBookingManager;

    /**
     * @var LegacyRenterRepository $renterRepository
     */
    private $renterRepository;

    /**
     * @var CarRepository
     */
    private $carRepository;

    /**
     * @var BookingRepository
     */
    private $bookingRepository;

    /**
     * @var TermsRepository
     */
    private $termsRepository;

    /**
     * @var RenterManager
     */
    private $renterManager;
    /**
     * @var MergedBookingService
     */
    private $mergedBookingService;

    /**
     * @var PdfGeneratorService
     */
    private $pdfGeneratorService;

    /**
     * @var TermsSplitterService
     */
    private $termsSplitterService;

    /**
     * @var EntityManagerInterface
     */
    private $entityManager;

    /**
     * @var InsuranceDepositRepository
     */
    private $insuranceDepositRepository;

    /**
     * @var MailerInterface
     */
    private $mailer;

    /**
     * @var WhatsAppService
     */
    private $whatsAppService;

    /**
     * @var string
     */
    private $fromAddress;

    /**
     * @var BookingClosureService
     */
    private $bookingClosureService;
    /**
     * @var BookingSendAgreementEmailService
     */
    private $bookingSendAgreementEmailService;

    /**
     * @var BookingEditDateChangeNotificationService
     */
    private $bookingEditDateChangeNotificationService;

    /**
     * @var BookingReminderInstantNotificationService
     */
    private $bookingReminderInstantNotificationService;
    /**
     * @var PaymentChargeableViewBuilder
     */
    private $paymentChargeableViewBuilder;

    public function __construct(
        PaginatedBookingsManager $paginatedBookingsManager,
        RetrieveBookingManager   $retrieveBookingManager,
        LegacyRenterRepository   $renterRepository,
        CarRepository            $carRepository,
        BookingRepository        $bookingRepository,
        TermsRepository          $termsRepository,
        RenterManager            $renterManager,
        MergedBookingService     $mergedBookingService,
        PdfGeneratorService      $pdfGeneratorService,
        TermsSplitterService       $termsSplitterService,
        EntityManagerInterface     $entityManager,
        InsuranceDepositRepository $insuranceDepositRepository,
        MailerInterface            $mailer,
        WhatsAppService            $whatsAppService,
        string                     $fromAddress,
        BookingClosureService      $bookingClosureService,
        BookingSendAgreementEmailService $bookingSendAgreementEmailService,
        BookingEditDateChangeNotificationService $bookingEditDateChangeNotificationService,
        BookingReminderInstantNotificationService $bookingReminderInstantNotificationService,
        PaymentChargeableViewBuilder $paymentChargeableViewBuilder
    ) {
        $this->paginatedBookingsManager = $paginatedBookingsManager;
        $this->retrieveBookingManager = $retrieveBookingManager;
        $this->renterRepository = $renterRepository;
        $this->carRepository = $carRepository;
        $this->bookingRepository = $bookingRepository;
        $this->termsRepository = $termsRepository;
        $this->renterManager = $renterManager;
        $this->mergedBookingService = $mergedBookingService;
        $this->pdfGeneratorService = $pdfGeneratorService;
        $this->termsSplitterService      = $termsSplitterService;
        $this->entityManager             = $entityManager;
        $this->insuranceDepositRepository = $insuranceDepositRepository;
        $this->mailer                    = $mailer;
        $this->whatsAppService           = $whatsAppService;
        $this->fromAddress               = $fromAddress;
        $this->bookingClosureService      = $bookingClosureService;
        $this->bookingSendAgreementEmailService = $bookingSendAgreementEmailService;
        $this->bookingEditDateChangeNotificationService = $bookingEditDateChangeNotificationService;
        $this->bookingReminderInstantNotificationService = $bookingReminderInstantNotificationService;
        $this->paymentChargeableViewBuilder = $paymentChargeableViewBuilder;
    }

    /**
     * @Route("/bookings/list/{page<\d+>?1}", name="admin_bookings_list")
     *
     * @param $page
     *
     * @param Request $request
     * @return Response
     */
    public function indexAction($page, Request $request): Response
    {
        $pickupDate = $request->get('pickup-date');
        $returnDate = $request->get('return-date');
        $bookedDate = $request->get('booked-date');
        $keyword    = $request->get('keyword');
        $renter     = $request->get('filter-renter');

        /**
         * @var Pagination $paginatedBooking
         */
        $paginatedBooking = $this->paginatedBookingsManager->getPaginatedBookings(
            $page,
            $pickupDate,
            $returnDate,
            $bookedDate,
            $keyword,
            $renter
        );

        /**
         * Find renters
         */
        $renters = $this->renterRepository->findAllRenters();

        return $this->render('admin/page/bookings/list.html.twig', [
            'bookings'  => $paginatedBooking,
            'pickupDate' => $pickupDate,
            'returnDate' => $returnDate,
            'bookedDate' => $bookedDate,
            'keyword'   => $keyword,
            'renters'   => $renters,
            'renterId'    => $renter
        ]);
    }

    /**
     * @Route("/booking/{bookingRef}/view", name="admin_bookings_view")
     *
     * @param $bookingRef
     * @return Response
     */
    public function viewAction($bookingRef): Response
    {
        $bookingInfo = $this->mergedBookingService->getBookingInfo($bookingRef);

        $qrCodePath = $this->renterManager->getRenterQRCodePath(
            $bookingInfo->getRenter()->getEncodedId(),
            $this->generateUrl('vendor_transaction_add', ['renterId' => $bookingInfo->getRenter()->getEncodedId()], UrlGeneratorInterface::ABSOLUTE_URL)
        );

        $commonBooking = $bookingInfo->getCommonBooking();

        // Get Insurance Deposit data
        $insuranceDeposit = null;
        if ($commonBooking) {
            $insuranceDeposit = $this->insuranceDepositRepository->findOneBy(['bookingRef' => $bookingInfo->getReference()]);
        }
        $pickupSigned = false;
        $returnSigned = false;

        if ($commonBooking) {
            if ($commonBooking->getPickup() && $commonBooking->getPickup()->getSignature()) {
                $pickupSigned = true;
            }

            if ($commonBooking->getReturns() && $commonBooking->getReturns()->getSignature()) {
                $returnSigned = true;
            }
        }

        $payment = $commonBooking ? $commonBooking->getPayment() : null;
        $chargeable = $this->paymentChargeableViewBuilder->buildFromPayment($payment);

//        $billing = $bookingInfo->getBooking()->getBilling();
        return $this->render('admin/page/bookings/view.html.twig', [
            'bookingInfo' => $bookingInfo,
            'commonBooking' => $commonBooking,
            'qrCodePath' => $qrCodePath,
            'insuranceDeposit' => $insuranceDeposit,
//            'billing' => $billing,
            'pickupSigned' => $pickupSigned,
            'returnSigned' => $returnSigned,
            'payment' => $payment,
            'chargeable' => $chargeable,
        ]);
    }

    /**
     * @Route("/booking/{bookingRef}/edit", name="admin_bookings_edit")
     *
     * @param $bookingRef
     * @param Request $request
     * @return RedirectResponse|Response
     * @throws Exception
     */
    public function editAction($bookingRef, Request $request)
    {
        $booking = $this->retrieveBookingManager->getBooking($bookingRef);

        /**
         * Selected Car
         * @var Car
         */
        $selectedCar = $booking->getLegacyBooking()->getCar();

        $bookingUpdateDTO = BookingUpdateDTO::create(
            $booking->getLegacyBooking()->getBookingPickup()->getDate(),
            $booking->getLegacyBooking()->getBookingReturn()->getDate(),
            $selectedCar
        );

        // Sauvegarder les anciennes dates pour comparer plus tard
        $originalPickupDate = clone $bookingUpdateDTO->getPickUpDate();
        $originalReturnDate = clone $bookingUpdateDTO->getReturnDate();

        $form = $this->createForm(BookingEditFormType::class, $bookingUpdateDTO, [
            'cars' => $this->carRepository->getCars(),
            'selectedCar' => $selectedCar->getCarReference()->getCode()
        ]);

        // Set seconds to 00 for datetime-local input compatibility
        $pickupDateWithoutSeconds = clone $bookingUpdateDTO->getPickUpDate();
        $pickupDateWithoutSeconds->setTime(
            (int) $pickupDateWithoutSeconds->format('H'),
            (int) $pickupDateWithoutSeconds->format('i'),
            0
        );

        $returnDateWithoutSeconds = clone $bookingUpdateDTO->getReturnDate();
        $returnDateWithoutSeconds->setTime(
            (int) $returnDateWithoutSeconds->format('H'),
            (int) $returnDateWithoutSeconds->format('i'),
            0
        );

        $form->get('pickupDate')->setData($pickupDateWithoutSeconds);
        $form->get('returnDate')->setData($returnDateWithoutSeconds);

        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $updatedPickUpDate = $form->get('pickupDate')->getData();
            $updatedReturnDate = $form->get('returnDate')->getData();

            $bookingUpdateDTO
                ->setPickUpDate($updatedPickUpDate)
                ->setReturnDate($updatedReturnDate)
            ;

            /**
             * Update car reference in legacy db if car choice updated
             */
            if ($selectedCar->getCarReference()->getCode() != $form->get('car')->getData()) {
                $this->carRepository->updateCar(
                    $booking->getLegacyBooking()->getBookingReference(),
                    $selectedCar->getCarReference()->getCode(),
                    $form->get('car')->getData()
                );
            }

            $this->bookingRepository->updateBooking(
                $booking->getLegacyBooking()->getBookingReference(),
                $updatedPickUpDate->getTimestamp(),
                $updatedReturnDate->getTimestamp()
            );

            // Si les dates ont changé : rappels instantanés (pickup/return) puis notifications édition (anti-doublon client)
            if ($originalPickupDate != $updatedPickUpDate || $originalReturnDate != $updatedReturnDate) {
                try {
                    $bookingInfo = $this->mergedBookingService->getBookingInfo($bookingRef);
                    if ($bookingInfo && $bookingInfo->getRenter()) {
                        $bookingStatus = $bookingInfo->getBookingStatus();
                        $isAfterCheckout = $bookingStatus === BookingStatus::STATUS_CHECKED_OUT;

                        $pickupChanged = $originalPickupDate != $updatedPickUpDate;
                        $returnChanged = $originalReturnDate != $updatedReturnDate;
                        $reminder = $this->bookingReminderInstantNotificationService->notifyAfterLegacyBookingDateChange(
                            $bookingInfo,
                            $pickupChanged,
                            $returnChanged
                        );
                        $notifyClient = !(($pickupChanged && $reminder['pickup']) || ($returnChanged && $reminder['return']));

                        $this->bookingEditDateChangeNotificationService->notifyDateChange(
                            $bookingInfo,
                            $originalPickupDate,
                            $originalReturnDate,
                            $updatedPickUpDate,
                            $updatedReturnDate,
                            $isAfterCheckout,
                            $notifyClient
                        );
                    }
                } catch (\Throwable $e) {
                    $this->addFlash('error', 'Unable to send booking update notification: ' . $e->getMessage());
                }
            }

            $this->addFlash('success', 'Booking update was successfull');

            return $this->redirectToRoute('admin_bookings_view', [
                'bookingRef' => $bookingRef
            ]);
        }

        return $this->render('admin/page/bookings/edit.html.twig', [
            'form' => $form->createView(),
            'booking' => $booking->getLegacyBooking()
        ]);
    }

    /**
     * @Route("/booking/{bookingRef}/agreement/preview", name="admin_bookings_agreement_preview")
     */
    public function previewAgreementAction($bookingRef, Request $request, PdfTokenService $pdfTokenService): Response
    {
        // Check if accessing via PDF token (for Node.js script)
        $token = $request->query->get('pdf_token');

//        if ($token) {
//            // Validate token
//            $validBookingRef = $pdfTokenService->validateToken($token);
//
//            if (!$validBookingRef || $validBookingRef !== $bookingRef) {
//                throw $this->createAccessDeniedException('Invalid or expired PDF token');
//            }
//            // Token is valid, proceed without authentication check
//        } else {
//            // Normal access - require authentication (handled by security.yaml)
//            $this->denyAccessUnlessGranted('ROLE_ADMIN');
//        }

        $bookingInfo = $this->mergedBookingService->getBookingInfo($bookingRef);

        $terms = $this->termsRepository->findAll();
        $termsSplitIndex = $this->termsSplitterService->calculateSplitIndex($terms);

        $qrCodePath = $this->renterManager->getRenterQRCodePath(
            $bookingInfo->getRenter()->getEncodedId(),
            $this->generateUrl('vendor_transaction_add', ['renterId' => $bookingInfo->getRenter()->getEncodedId()], UrlGeneratorInterface::ABSOLUTE_URL)
        );

        // For preview, use asset URL
        $carDiagramPath = $request->getSchemeAndHttpHost() . '/assets/img/agreement/car.png';
        $commonBooking = $bookingInfo->getCommonBooking();
        $payment = $commonBooking ? $commonBooking->getPayment() : null;
        $chargeable = $this->paymentChargeableViewBuilder->buildFromPayment($payment);

        return $this->render('admin/page/bookings/agreement_pdf.html.twig', [
            'bookingInfo' => $bookingInfo,
            'commonBooking' => $commonBooking,
            'payment' => $payment,
            'chargeable' => $chargeable,
            'baseUrl' => $request->getBaseUrl(),
            'terms' => $terms,
            'termsSplitIndex' => $termsSplitIndex,
            'qrCodePath' => $qrCodePath,
            'carDiagramPath' => $carDiagramPath,
            'isPdf' => false
        ]);
    }

    /**
     * @Route("/booking/{bookingRef}/agreement/download", name="admin_bookings_agreement_download")
     */
    public function downloadAgreementAction($bookingRef, Request $request)
    {
        $bookingInfo = $this->mergedBookingService->getBookingInfo($bookingRef);

        $terms = $this->termsRepository->findAll();
        $termsSplitIndex = $this->termsSplitterService->calculateSplitIndex($terms);

        $qrCodePath = $this->renterManager->getRenterQRCodePath(
            $bookingInfo->getRenter()->getEncodedId(),
            $this->generateUrl('vendor_transaction_add', ['renterId' => $bookingInfo->getRenter()->getEncodedId()], UrlGeneratorInterface::ABSOLUTE_URL)
        );

        // Convert car diagram to base64 for PDF
        $carDiagramFilePath = $this->getParameter('kernel.project_dir') . '/public/assets/img/agreement/car.png';
        $carDiagramBase64 = null;
        if (file_exists($carDiagramFilePath)) {
            $imageData = file_get_contents($carDiagramFilePath);
            $carDiagramBase64 = 'data:image/png;base64,' . base64_encode($imageData);
        }

        // Get signatures from Pickup and Return
        $pickupSignature = null;
        $returnSignature = null;
        $commonBooking = $bookingInfo->getCommonBooking();
        
        if ($commonBooking) {
            if ($commonBooking->getPickup() && $commonBooking->getPickup()->getSignature()) {
                $pickupSignature = $commonBooking->getPickup()->getSignature();
            }
            if ($commonBooking->getReturns() && $commonBooking->getReturns()->getSignature()) {
                $returnSignature = $commonBooking->getReturns()->getSignature();
            }
        }

        // Get Payment data
        $payment = null;
        if ($commonBooking && $commonBooking->getPayment()) {
            $payment = $commonBooking->getPayment();
        }
        $chargeable = $this->paymentChargeableViewBuilder->buildFromPayment($payment);

        // Get Insurance Deposit data
        $insuranceDeposit = $this->insuranceDepositRepository->findOneBy(['bookingRef' => $bookingInfo->getReference()]);

        $fileName = sprintf('%s_agreement_%s.pdf',
            (new DateTime())->format('Ymd'),
            $bookingRef
        );

        return $this->pdfGeneratorService->generateFromTemplate(
            'admin/page/bookings/agreement_pdf.html.twig',
            [
                'bookingInfo' => $bookingInfo,
                'commonBooking' => $commonBooking,
                'baseUrl' => $request->getBaseUrl(),
                'terms' => $terms,
                'termsSplitIndex' => $termsSplitIndex,
                'qrCodePath' => $qrCodePath,
                'carDiagramPath' => $carDiagramBase64,
                'pickupSignature' => $pickupSignature,
                'returnSignature' => $returnSignature,
                'payment' => $payment,
                'chargeable' => $chargeable,
                'insuranceDeposit' => $insuranceDeposit,
                'isPdf' => true
            ],
            $fileName
        );
    }

    /**
     * @Route("/booking/{bookingRef}/send-qr-code", name="admin_bookings_send_qr_code")
     */
    public function sendQRCode(
        string $bookingRef,
        MailerInterface $mailer,
        LoggerInterface $logger
    ): RedirectResponse
    {
        $bookingInfo = $this->mergedBookingService->getBookingInfo($bookingRef);

        $qrCodePath = $this->renterManager->getRenterQRCodePathString(
            $bookingInfo->getRenter()->getEncodedId(),
            $this->generateUrl('vendor_transaction_add', ['renterId' => $bookingInfo->getRenter()->getEncodedId()], UrlGeneratorInterface::ABSOLUTE_URL)
        );

        $email = (new TemplatedEmail())
            ->from($this->fromAddress)
            ->to($bookingInfo->getRenter()->getEmail())
            ->addCc($this->fromAddress)
            ->subject(sprintf('QR Code for booking reference %s', $bookingRef))
            ->htmlTemplate('renter/email/qr-code.html.twig')
            ->embed($qrCodePath, 'qrcode.png', 'image/png')
            ->context([
                'bookingInfo' => $bookingInfo
            ])
        ;

        try {
            $mailer->send($email);
            $this->addFlash('success', 'QR Code has been sent.');
        } catch (TransportExceptionInterface $exception) {
            $this->addFlash('error', 'An error has occurred.');
            $logger->error(sprintf('Error sending mail for reference %s with error {%s}', $bookingRef, $exception->getMessage()));
        }

        return $this->redirectToRoute('admin_planning_list');
    }

    /**
     * @Route("/booking/{bookingRef}/signature/save", name="admin_bookings_signature_save", methods={"POST"})
     */
    public function saveSignature(string $bookingRef, Request $request): JsonResponse
    {
        try {
            // Verify booking exists
            $bookingInfo = $this->mergedBookingService->getBookingInfo($bookingRef);
            if (!$bookingInfo) {
                return new JsonResponse(['success' => false, 'error' => 'Booking not found'], 404);
            }

            // Get the common booking entity
            $commonBooking = $bookingInfo->getCommonBooking();
            if (!$commonBooking) {
                return new JsonResponse(['success' => false, 'error' => 'Common booking not found'], 404);
            }

            // Get JSON data from request
            $data = json_decode($request->getContent(), true);

            if ($data === null || !isset($data['signature']) || !isset($data['type'])) {
                return new JsonResponse(['success' => false, 'error' => 'Invalid JSON data: signature and type are required'], 400);
            }

            $signature = $data['signature'];
            $type = $data['type']; // 'pickup' or 'return'

            // Save signature in Pickup or Return based on type
            if ($type === 'pickup') {
                $pickup = $commonBooking->getPickup();
                if (!$pickup) {
                    return new JsonResponse(['success' => false, 'error' => 'Pickup not found'], 404);
                }
                $pickup->setSignature($signature);
                $this->entityManager->persist($pickup);
            } elseif ($type === 'return') {
                $return = $commonBooking->getReturns();
                if (!$return) {
                    return new JsonResponse(['success' => false, 'error' => 'Return not found'], 404);
                }
                $return->setSignature($signature);
                $this->entityManager->persist($return);
            } else {
                return new JsonResponse(['success' => false, 'error' => 'Invalid type. Must be "pickup" or "return"'], 400);
            }

            // Save to database
            $this->entityManager->flush();

            return new JsonResponse([
                'success' => true,
                'message' => 'Signature saved successfully',
            ]);

        } catch (\Exception $e) {
            return new JsonResponse([
                'success' => false,
                'error' => 'An error occurred: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * @Route("/booking/{bookingRef}/signature/get", name="admin_bookings_signature_get", methods={"GET"})
     */
    public function getSignature(string $bookingRef, Request $request): JsonResponse
    {
        try {
            // Verify booking exists
            $bookingInfo = $this->mergedBookingService->getBookingInfo($bookingRef);
            if (!$bookingInfo) {
                return new JsonResponse(['success' => false, 'error' => 'Booking not found'], 404);
            }

            // Get the common booking entity
            $commonBooking = $bookingInfo->getCommonBooking();
            if (!$commonBooking) {
                return new JsonResponse(['success' => false, 'error' => 'Common booking not found'], 404);
            }

            // Get type from query parameter
            $type = $request->query->get('type');
            if (!in_array($type, ['pickup', 'return'])) {
                return new JsonResponse(['success' => false, 'error' => 'Invalid type parameter. Must be "pickup" or "return"'], 400);
            }

            $signature = null;
            if ($type === 'pickup') {
                $pickup = $commonBooking->getPickup();
                if ($pickup) {
                    $signature = $pickup->getSignature();
                }
            } elseif ($type === 'return') {
                $return = $commonBooking->getReturns();
                if ($return) {
                    $signature = $return->getSignature();
                }
            }

            if (!$signature) {
                return new JsonResponse([
                    'success' => true,
                    'signature' => null,
                    'message' => 'No signature found'
                ]);
            }

            return new JsonResponse([
                'success' => true,
                'signature' => $signature,
            ]);

        } catch (\Exception $e) {
            return new JsonResponse([
                'success' => false,
                'error' => 'An error occurred: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * @Route("/booking/{bookingRef}/close", name="admin_bookings_close")
     *
     * @param string $bookingRef
     * @param Request $request
     * @return RedirectResponse
     */
    public function closeAction(string $bookingRef, Request $request): RedirectResponse
    {
        try {
            $this->bookingClosureService->closeBooking($bookingRef);

            $this->addFlash('success', 'Booking closed successfully. Email sent to customer.');
        } catch (Exception $e) {
            $this->addFlash('error', $e->getMessage());

            if (strpos($e->getMessage(), 'not found') !== false) {
                return $this->redirectToRoute('admin_planning_list');
            }
        }

        return $this->redirectToRoute('admin_bookings_view', ['bookingRef' => $bookingRef]);
    }
        /**
     * @Route("/booking/{bookingRef}/send-agreement", name="admin_bookings_send_agreement")
     */
    public function sendAgreementPickup(string $bookingRef): RedirectResponse
    {
        try {
            $bookingInfo = $this->mergedBookingService->getBookingInfo($bookingRef);

            if (!$bookingInfo) {
                throw new \Exception('Booking not found');
            }

            $this->bookingSendAgreementEmailService->sendAgreementEmail($bookingInfo);

            $this->addFlash('success', 'Agreement email sent successfully.');
        } catch (\Throwable $e) {
            $this->addFlash('error', 'Error sending agreement: ' . $e->getMessage());
        }

        return $this->redirectToRoute('admin_bookings_view', [
            'bookingRef' => $bookingRef
        ]);
    }

}
