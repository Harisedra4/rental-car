<?php

namespace App\Controller\Admin;

use App\DTO\Pagination\Pagination;
use App\Entity\PaymentLink;
use App\Form\PaymentLink\PaymentLinkFormType;
use App\Model\Pagination\Criteria;
use App\Repository\PaymentLinkRepository;
use App\Repository\Booking\BookingRepository;
use App\Repository\Booking\ManualBookingRepository;
use App\Service\Booking\MergedBookingService;
use App\Service\Booking\PaymentLinkService;
use App\Service\Notification\NotificationChannelResolver;
use Doctrine\ORM\EntityManagerInterface;
use Ramsey\Uuid\Uuid;
use Sensio\Bundle\FrameworkExtraBundle\Configuration\IsGranted;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use App\Legacy\Repository\Booking\BookingRepository as BookingLegacyRepository;

/**
 * @IsGranted("ROLE_ADMIN")
 */
class PaymentLinkController extends AbstractController
{
    private $entityManager;
    private $paymentLinkRepository;
    private $bookingRepository;
    private $manualBookingRepository;
    private $mergedBookingService;
    private $paymentLinkService;
    private $notificationChannelResolver;

    public function __construct(
        PaymentLinkRepository   $paymentLinkRepository,
        BookingLegacyRepository       $bookingRepository,
        ManualBookingRepository $manualBookingRepository,
        EntityManagerInterface  $entityManager,
        MergedBookingService $mergedBookingService,
        PaymentLinkService $paymentLinkService,
        NotificationChannelResolver $notificationChannelResolver
    ) {
        $this->paymentLinkRepository = $paymentLinkRepository;
        $this->bookingRepository = $bookingRepository;
        $this->manualBookingRepository = $manualBookingRepository;
        $this->entityManager = $entityManager;
        $this->mergedBookingService = $mergedBookingService;
        $this->paymentLinkService = $paymentLinkService;
        $this->notificationChannelResolver = $notificationChannelResolver;
    }

    /**
     * @Route("/payment-links/{page<\d+>?1}", name="admin_payment_link_list")
     */
    public function indexAction($page): Response
    {
        $criteria = Criteria::fromArray([]);

        $paginatedCollection = $this->paymentLinkRepository->paginateCollection(
            $criteria,
            $page,
            Pagination::ITEM_PER_PAGE,
            'admin_payment_link_list'
        );

        return $this->render('admin/page/payment_link/list.html.twig', [
            'pagination' => $paginatedCollection
        ]);
    }

    /**
     * @Route("/payment-links/new", name="admin_payment_link_new")
     * @Route("/payment-links/{paymentLink}/edit", name="admin_payment_link_edit")
     */
    public function formAction(Request $request, ?PaymentLink $paymentLink = null): Response
    {
        $entity = $paymentLink ?? new PaymentLink();

        // Get booking choices for the form
        $bookingChoices = $this->getBookingChoices();

        $form = $this->createForm(PaymentLinkFormType::class, $entity, [
            'booking_choices' => $bookingChoices
        ]);

        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // Generate UUID for new payment links
            if (!$entity->getId()) {
                $entity->setUuid(Uuid::uuid4()->toString());
            }

            $this->entityManager->persist($entity);
            $this->entityManager->flush();

            $this->addFlash('success', 'Payment link saved successfully');

            return $this->redirectToRoute('admin_payment_link_list');
        }

        return $this->render('admin/page/payment_link/form.html.twig', [
            'form' => $form->createView(),
            'paymentLink' => $paymentLink
        ]);
    }

    /**
     * @Route("/payment-links/{paymentLink}/show", name="admin_payment_link_show")
     */
    public function showAction(PaymentLink $paymentLink): Response
    {
        return $this->render('admin/page/payment_link/show.html.twig', [
            'paymentLink' => $paymentLink
        ]);
    }

    /**
     * @Route("/payment-links/{paymentLink}/toggle-status", name="admin_payment_link_toggle_status")
     */
    public function toggleStatusAction(PaymentLink $paymentLink): RedirectResponse
    {
        $paymentLink->setIsActive(!$paymentLink->isActive());
        $this->entityManager->persist($paymentLink);
        $this->entityManager->flush();

        $status = $paymentLink->isActive() ? 'activated' : 'deactivated';
        $this->addFlash('success', "Payment link {$status} successfully");

        return $this->redirectToRoute('admin_payment_link_list');
    }

    /**
     * @Route("/payment-links/{paymentLink}/delete", name="admin_payment_link_delete")
     */
    public function deleteAction(PaymentLink $paymentLink): RedirectResponse
    {
        $this->entityManager->remove($paymentLink);
        $this->entityManager->flush();

        $this->addFlash('success', 'Payment link deleted successfully');

        return $this->redirectToRoute('admin_payment_link_list');
    }

    /**
     * @Route("/payment-links/{paymentLink}/send-notification/{channel}", name="admin_payment_link_send_notification")
     */
    public function sendNotificationAction(string $channel, PaymentLink $paymentLink): RedirectResponse
    {
        $booking = $paymentLink->getBooking();
        if (!$booking || !$booking->getRenter()) {
            $this->addFlash('error', 'No customer information found for this payment link');
            return $this->redirectToRoute('admin_payment_link_list');
        }

        $customerPhone = $booking->getRenter()->getPhone();
        $customerEmail = $booking->getRenter()->getEmail();
        $customerName = $booking->getRenter()->getFullName();

        // Prepare notification context
        $context = [
            'paymentLink' => $paymentLink,
            'booking' => $booking,
            'customerPhone' => $customerPhone,
            'customerEmail' => $customerEmail,
            'customerName' => $customerName,
        ];

        // Send notification using resolver
        try {
            $notificationChannel = $this->notificationChannelResolver->resolve($channel, 'payment_link');
            $notificationChannel->send($context);

            $this->addFlash('success', ucfirst($channel) . " message sent to {$customerName} successfully");
        } catch (\Exception $e) {
            $this->addFlash('error', 'Error sending ' . $channel . ' message: ' . $e->getMessage());
        }

        return $this->redirectToRoute('admin_payment_link_list');
    }

    /**
     * @Route("/payment-links/booking-data/{bookingRef}", name="admin_payment_link_booking_data")
     */
    public function getBookingDataAction(string $bookingRef): JsonResponse
    {
        $booking = $this->mergedBookingService->getBookingInfo($bookingRef);

        if (!$booking) {
            return new JsonResponse(['error' => 'Booking not found'], 404);
        }

            // Vérifier si payment link existe
        $existingPaymentLink = $this->paymentLinkRepository->findOneBy([
            'bookingRef' => $bookingRef
        ]);

        $paymentLinkExists = $existingPaymentLink !== null;

        $tempPaymentLink = $existingPaymentLink ?? new PaymentLink();
        $tempPaymentLink->setBookingRef($bookingRef);
        $tempPaymentLink->setBooking($booking);
        // Use PaymentLinkService to fill amount fields
        $this->paymentLinkService->fillAmountField($tempPaymentLink);

        $data = [
            'customerName' => (string)$booking->getRenter(),
            'customerEmail' => $booking->getRenter() ? $booking->getRenter()->getEmail() : '',
            'rentalAmount' => $tempPaymentLink->getRentalAmount() ?? 0,
            'serviceAmount' => $tempPaymentLink->getServiceAmount() ?? 0,
            'insuranceAmount' => $tempPaymentLink->getInsuranceAmount() ?? 0,
            'mobipaidPaymentAmount' => $tempPaymentLink->getMobipaidPaymentAmount() ?? 0,
            'mobipaidPreAuthAmount' => $tempPaymentLink->getMobipaidPreAuthAmount() ?? 0,
            'paymentLinkExists' => $paymentLinkExists
        ];

        return new JsonResponse($data);
    }

    private function getBookingChoices(): array
    {
        $choices = array_column($this->bookingRepository->getAllRefs(), 'ref');
        $manualBookings = $this->manualBookingRepository->findAll();

        foreach ($manualBookings as $booking) {
            $choices[] = $booking->getReference();
        }

        // Remove duplicates and filter out empty/null values
        $choices = array_unique($choices);
        $choices = array_filter($choices, function($value) {
            return !empty($value) && $value !== null;
        });
        
        // Sort the values
        sort($choices);

        // Convert to associative array where key = value = booking reference
        $result = array_combine($choices, $choices);
        
        return $result;
    }
}
