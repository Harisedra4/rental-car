<?php

namespace App\Controller\Admin\Booking;

use App\Constant\BookingStatus;
use App\Entity\Booking\ManualBooking;
use App\Entity\Vehicle\Vehicle;
use App\Entity\Vehicle\VehicleOccupation;
use App\Form\Vehicle\VehicleOccupationFormType;
use App\Legacy\Repository\Renter\RenterRepository as LegacyRenterRepository;
use App\Model\Booking\BookingInfo;
use App\Repository\Booking\RenterRepository;
use App\Repository\UserRepository;
use App\Repository\Vehicle\VehicleOccupationRepository;
use App\Repository\Vehicle\VehicleRepository;
use App\Service\Booking\MergedBookingService;
use App\Service\Booking\MergedBookingsPaginator;
use App\Service\Notification\NotificationChannelResolver;
use App\Service\Notification\PlanningNotificationService;
use App\Service\Representative\RepresentativeProviderResolver;
use App\Repository\Partner\PartnerRepository;
use App\Service\Vehicle\VehicleAssignmentContext;
use App\Service\Vehicle\VehicleConflictService;
use DateTime;
use Doctrine\ORM\EntityManagerInterface;
use Exception;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;
use Symfony\Bridge\Twig\Mime\TemplatedEmail;
use Symfony\Component\Mailer\MailerInterface;

/**
 * @Route("/booking/planning", name="admin_planning_")
 */
class PlanningController extends AbstractController
{
    private $mergedBookingsPaginator;
    private $entityManager;
    private $legacyRenterRepository;
    private $renterRepository;
    private $representativeProviderResolver;
    private $notificationChannelResolver;
    private $planningNotificationService;
    private $mailer;
    private $partnerRepository;
    private $fromAddress;

    public function __construct(
        MergedBookingsPaginator        $mergedBookingsPaginator,
        EntityManagerInterface         $entityManager,
        LegacyRenterRepository         $legacyRenterRepository,
        RenterRepository               $renterRepository,
        RepresentativeProviderResolver $representativeProviderResolver,
        NotificationChannelResolver    $notificationChannelResolver,
        PlanningNotificationService    $planningNotificationService,
        MailerInterface                $mailer,
        PartnerRepository              $partnerRepository,
        string                         $fromAddress
    )
    {
        $this->mergedBookingsPaginator = $mergedBookingsPaginator;
        $this->entityManager = $entityManager;
        $this->legacyRenterRepository = $legacyRenterRepository;
        $this->renterRepository = $renterRepository;
        $this->representativeProviderResolver = $representativeProviderResolver;
        $this->notificationChannelResolver = $notificationChannelResolver;
        $this->planningNotificationService = $planningNotificationService;
        $this->mailer = $mailer;
        $this->partnerRepository = $partnerRepository;
        $this->fromAddress = $fromAddress;
    }

    /**
     * @Route("/list/{page<\d+>?1}", name="list")
     *
     * @param $page
     * @param Request $request
     * @return Response
     */
    public function indexAction($page, Request $request): Response
    {
        $dateRange = $request->get('dateRange');
        $keyword = $request->get('keyword');
        $renterId = $request->get('renterId');
        $bookingStatus = $request->get('bookingStatus');
        $vehicleNumber = $request->get('vehicleNumber');
        $partnerId = $request->get('partnerId');
        $partnerId = ($partnerId === '' || $partnerId === null) ? null : (int)$partnerId;

        $startDate = null;
        $endDate = null;

        if ($dateRange) {
            $dates = explode(' - ', $dateRange);
            if (count($dates) === 2) {
                $startDate = DateTime::createFromFormat('d/m/Y', $dates[0]);
                $endDate = DateTime::createFromFormat('d/m/Y', $dates[1]);
            }
        } else {
            // Set default date range if none provided
            $startDate = new DateTime('yesterday');
            $endDate = new DateTime('+60 days');
            $dateRange = $startDate->format('d/m/Y') . ' - ' . $endDate->format('d/m/Y');
        }


        $startDate->setTime(0, 0, 0);
        $endDate->setTime(23, 59, 59);

        $bookings = $this->mergedBookingsPaginator->getPaginatedMergedBookings(
            $page,
            $startDate,
            $endDate,
            $keyword,
            $renterId,
            $bookingStatus,
            $vehicleNumber,
            $partnerId
        );

        // Get all renters (both types)
        $legacyRenters = $this->legacyRenterRepository->findAllRenters();
        $newRenters = $this->renterRepository->findAll();

        // Combine and format renters for the dropdown
        $renters = [];

        // Add legacy renters
        foreach ($legacyRenters as $renter) {
            $renters[] = [
                'id' => 'legacy_' . $renter->getId(),
                'name' => $renter->getLastName() . ' ' . $renter->getFirstName(),
                'email' => $renter->getEmail(),
                'type' => 'legacy'
            ];
        }

        // Add new renters
        foreach ($newRenters as $renter) {
            $renters[] = [
                'id' => 'new_' . $renter->getId(),
                'name' => $renter->getSurname() . ' ' . $renter->getOtherName(),
                'email' => $renter->getEmail(),
                'type' => 'new'
            ];
        }

        // Sort renters by name
        usort($renters, function ($a, $b) {
            return strcmp($a['name'], $b['name']);
        });


        $bookingStatusOptions = BookingStatus::ALL_STATUSES;

        // Partners (rental car partners)
        $partners = $this->partnerRepository->findAll();

        // Utiliser le resolver pour obtenir les représentants selon le contexte (Admin)
        $currentUser = $this->getUser();
        $representativeEntities = $this->representativeProviderResolver->getRepresentatives($currentUser);

        // Serialize representatives manually to avoid circular references
        $representatives = [];
        foreach ($representativeEntities as $rep) {
            $representatives[] = [
                'id' => $rep->getId(),
                'name' => $rep->getName(),
                'email' => $rep->getEmail(),
            ];
        }

        return $this->render('admin/page/bookings/planning/list.html.twig', [
            'bookings' => $bookings,
            'renters' => $renters,
            'representatives' => $representatives,
            'filters' => [
                'dateRange' => $dateRange,
                'keyword' => $keyword,
                'renterId' => $renterId,
                'bookingStatus' => $bookingStatus,
                'vehicleNumber' => $vehicleNumber,
                'partnerId' => $partnerId
            ],
            'bookingStatusOptions' => $bookingStatusOptions,
            'partners' => $partners
        ]);
    }

    /**
     * @Route("/{reference}/change-status/{status}", name="change_status")
     *
     * @param $reference
     * @param $status
     * @return Response
     */
    public function changeStatusAction(
        $reference,
        $status,
        MergedBookingService $mergedBookingService,
        Request $request
    ): Response
    {
        $allowedStatuses = ['accepted', 'rejected', 'canceled'];

        if (!in_array($status, $allowedStatuses)) {
            $this->addFlash('error', 'Invalid status. Allowed statuses are: ' . implode(', ', $allowedStatuses));
            return $this->redirectToRoute('admin_planning_list', $request->get('filters'));
        }

        $mergedBookingService->changeStatus($reference, $status);

        // Après changement de statut (accepté / rejeté / annulé), envoyer les notifications
        $booking = $mergedBookingService->getBookingInfo($reference);
        if ($booking && $booking->getRenter()) {
            try {
                $this->planningNotificationService->notifyCustomerOnStatusChange($booking, $status);
            } catch (\Throwable $e) {
                $this->addFlash('error', 'Unable to send notification: ' . $e->getMessage());
            }
            if ($status === 'canceled') {
                try {
                    $this->planningNotificationService->notifyRepresentativesOnBookingCanceled($booking);
                } catch (\Throwable $e) {
                    $this->addFlash('error', 'Unable to send notification: ' . $e->getMessage());
                }
            }
        }


        $this->addFlash('success', 'Booking status changed successfully');

        return $this->redirectToRoute('admin_planning_list', $request->get('filters'));
    }

    /**
     * @Route("/{reference}/assign-car", name="assign_car")
     *
     * @param $reference
     * @param Request $request
     * @param MergedBookingService $mergedBookingService
     * @return Response
     */
    public function assignCarAction(
        $reference,
        Request $request,
        MergedBookingService $mergedBookingService,
        VehicleOccupationRepository $vehicleOccupationRepository,
        UrlGeneratorInterface $urlGenerator,
        VehicleRepository $vehicleRepository,
        VehicleAssignmentContext $assignmentContext
    ): Response
    {
        $booking = $mergedBookingService->getBookingInfo($reference);

        if (!$booking) {
            throw new NotFoundHttpException(sprintf('Booking with reference %s not found', $reference));
        }

        // Check if the vehicle is already checked out (pickup done)
        if ($booking->isReadyForCheckIn()) {
            $this->addFlash('error', 'Cannot assign car: The vehicle has already been checked out for this booking.');
            return $this->redirectToRoute('admin_planning_list', $request->get('filters', []));
        }

        $booking->setUrlGenerator($urlGenerator);

        $isCarAlreadyAssigned = false;
        $currentVehicle = null;

        $vehicleOccupation = $vehicleOccupationRepository->findOneBy(['bookingReference' => $reference]) ?? new VehicleOccupation();

        if ($vehicleOccupation && $vehicleOccupation->getVehicle() && $vehicleOccupation->getId() !== null) {
            $isCarAlreadyAssigned = true;
            $currentVehicle = $vehicleOccupation->getVehicle();
        } else {
            // For new assignments, ensure no vehicle is pre-selected
            $vehicleOccupation->setVehicle(null);
        }

        $vehicleOccupation
            ->setVehType($booking->getBooking()->getCar())
            ->setLegacyVehType($booking->getVehType())
            ->setBookingType($booking->getType())
            ->setStartDate($booking->getPickupDate())
            ->setEndDate($booking->getReturnDate())
            ->setBookingReference($reference);

        $form = $this->createForm(VehicleOccupationFormType::class, $vehicleOccupation);

        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $selectedVehicle = $vehicleOccupation->getVehicle();
            if ($selectedVehicle && $selectedVehicle->getId() != $request->get('vehicle_occupation_form', [])['vehicle']) {
                $selectedVehicle = $vehicleRepository->findOneBy(['id' => $request->get('vehicle_occupation_form', [])['vehicle']]);
                if ($selectedVehicle) {
                    $vehicleOccupation->setVehicle($selectedVehicle);
                }
            }

            if (!$currentVehicle || ($selectedVehicle && $currentVehicle && $selectedVehicle->getId() != $currentVehicle->getId())) {
                // Récupérer le choix de l'utilisateur depuis le formulaire/JavaScript
                // Le choix est passé via un champ caché ajouté par le JavaScript du modal
                $userChoice = $request->request->get('user_assignment_choice', 'unassign');

                // Stocker le choix dans le contexte pour que le subscriber puisse y accéder
                $assignmentContext->setUserChoice($userChoice, $reference);

                // Si on change de véhicule (pas juste une nouvelle attribution), envoyer notification de désallocation pour l'ancien véhicule
                if ($currentVehicle && $selectedVehicle && $currentVehicle->getId() != $selectedVehicle->getId()) {
                    $this->sendVehicleAssignmentNotifications($booking, $currentVehicle, false);
                }

                // L'Event Subscriber s'occupera de la gestion des conflits en fonction du choix utilisateur
                $vehicleOccupation->setVehicle($selectedVehicle);
                $this->entityManager->persist($vehicleOccupation);
                $this->entityManager->flush();

                // Nettoyer le contexte après le flush
                $assignmentContext->clear();

                // Envoyer les emails de notification (supplier et RCFA) pour le nouveau véhicule
                if ($selectedVehicle) {
                    $this->planningNotificationService->notifySupplierAndRcfaOnVehicleAssignment($booking, $selectedVehicle, true);
                }

                $this->addFlash('success', 'Vehicle assigned successfully');
            }

            return $this->redirectToRoute('admin_planning_list', $request->get('filters', []));
        }

        return $this->render('admin/page/bookings/planning/assign-car.html.twig', [
            'form' => $form->createView(),
            'errors' => $form->getErrors(true),
            'booking' => $booking,
            'isCarAlreadyAssigned' => $isCarAlreadyAssigned,
        ]);
    }


    /**
     * @Route("/{reference}/unassign-car", name="unassign_car")
     *
     * @param $reference
     * @param Request $request
     * @param MergedBookingService $mergedBookingService
     * @return Response
     */
    public function unassignCarAction($reference, Request $request, MergedBookingService $mergedBookingService, VehicleOccupationRepository $vehicleOccupationRepository): Response
    {
        $booking = $mergedBookingService->getBookingInfo($reference);

        if (!$booking) {
            throw new NotFoundHttpException(sprintf('Booking with reference %s not found', $reference));
        }

        // Check if the vehicle is already checked out (pickup done)
        if ($booking->isReadyForCheckIn()) {
            $this->addFlash('error', 'Cannot unassign car: The vehicle has already been checked out for this booking.');
            return $this->redirectToRoute('admin_planning_list', $request->get('filters', []));
        }

        $vehicleOccupation = $vehicleOccupationRepository->findOneBy(['bookingReference' => $reference]) ?? new VehicleOccupation();

        if ($vehicleOccupation && $vehicleOccupation->getId() !== null) {
            $vehicle = $vehicleOccupation->getVehicle();

            $this->entityManager->remove($vehicleOccupation);
            $this->entityManager->flush();

            // Envoyer les emails de notification (supplier et RCFA)
            if ($vehicle) {
                $this->planningNotificationService->notifySupplierAndRcfaOnVehicleAssignment($booking, $vehicle, false);
            }

            $this->addFlash('success', 'Vehicle unassigned successfully');
        } else {
            $this->addFlash('error', 'There is no vehicle to unassign for this booking');
        }

        return $this->redirectToRoute('admin_planning_list', $request->get('filters', []));
    }

    /**
     * @Route("/get-affected-bookings", name="get_affected_bookings", methods={"GET"})
     *
     * @param Request $request
     * @param MergedBookingService $mergedBookingService
     * @param VehicleOccupationRepository $vehicleOccupationRepository
     * @return JsonResponse
     */
    public function getAffectedBookingsAction(Request $request, MergedBookingService $mergedBookingService, VehicleOccupationRepository $vehicleOccupationRepository, VehicleConflictService $vehicleConflictService): JsonResponse
    {
        $reference = $request->query->get('reference');

        if (!$reference) {
            return new JsonResponse(['error' => 'Reference is required'], 400);
        }

        $booking = $mergedBookingService->getBookingInfo($reference);
        if (!$booking) {
            return new JsonResponse(['error' => 'Booking not found'], 404);
        }

        $vehicleOccupation = $vehicleOccupationRepository->findOneBy(['bookingReference' => $reference]);
        if (!$vehicleOccupation || !$vehicleOccupation->getVehicle()) {
            return new JsonResponse(['affectedBookings' => []]);
        }

        $vehicle = $vehicleOccupation->getVehicle();
        $startDate = $vehicleOccupation->getStartDate();

        // Get future occupations for this vehicle
        $futureOccupations = $vehicleConflictService->getFutureOccupations(
            $vehicle,
            $startDate,
            $reference
        );

        $affectedBookings = [];
        foreach ($futureOccupations as $occupation) {
            $futureBooking = $mergedBookingService->getBookingInfo($occupation->getBookingReference());
            if ($futureBooking) {
                $affectedBookings[] = [
                    'reference' => $occupation->getBookingReference(),
                    'customerName' => $futureBooking->getRenter() ? $futureBooking->getRenter()->getFullName() : 'N/A',
                    'period' => $occupation->getStartDate()->format('d/m/Y H:i') . ' - ' . $occupation->getEndDate()->format('d/m/Y H:i'),
                    'vehicleInfo' => $vehicle->getNumber() . ' - ' . $vehicle->getModel()
                ];
            }
        }

        return new JsonResponse(['affectedBookings' => $affectedBookings]);
    }

    /**
     * @Route("/check-vehicle-overlap", name="check_vehicle_overlap", methods={"GET"})
     *
     * @param Request $request
     * @param MergedBookingService $mergedBookingService
     * @param VehicleOccupationRepository $vehicleOccupationRepository
     * @param VehicleRepository $vehicleRepository
     * @return JsonResponse
     */
    public function checkVehicleOverlapAction(
        Request                     $request,
        MergedBookingService        $mergedBookingService,
        VehicleOccupationRepository $vehicleOccupationRepository,
        VehicleRepository           $vehicleRepository
    ): JsonResponse
    {
        $vehicleId = $request->query->get('vehicleId');
        $bookingReference = $request->query->get('bookingReference');
        $startDate = $request->query->get('startDate');
        $endDate = $request->query->get('endDate');

        if (!$vehicleId || !$bookingReference || !$startDate || !$endDate) {
            return new JsonResponse(['error' => 'Missing required parameters'], 400);
        }

        $vehicle = $vehicleRepository->find($vehicleId);
        if (!$vehicle) {
            return new JsonResponse(['error' => 'Vehicle not found'], 404);
        }

        // Parse dates
        $start = DateTime::createFromFormat('Y-m-d H:i:s', $startDate);
        $end = DateTime::createFromFormat('Y-m-d H:i:s', $endDate);

        if (!$start || !$end) {
            return new JsonResponse(['error' => 'Invalid date format'], 400);
        }

        // Get all occupations for this vehicle
        $occupations = $vehicleOccupationRepository->findBy(['vehicle' => $vehicle]);

        $hasOverlap = false;
        $affectedBookings = [];

        foreach ($occupations as $occupation) {
            // Skip current booking
            if ($occupation->getBookingReference() === $bookingReference) {
                continue;
            }

            $occStart = $occupation->getStartDate();
            $occEnd = $occupation->getEndDate();

            // Check if dates overlap
            if ($start < $occEnd && $end > $occStart) {
                $hasOverlap = true;

                // Get booking info
                $futureBooking = $mergedBookingService->getBookingInfo($occupation->getBookingReference());
                if ($futureBooking) {
                    $affectedBookings[] = [
                        'reference' => $occupation->getBookingReference(),
                        'customerName' => $futureBooking->getRenter() ? $futureBooking->getRenter()->getFullName() : 'N/A',
                        'period' => $occStart->format('d/m/Y H:i') . ' - ' . $occEnd->format('d/m/Y H:i'),
                    ];
                }
            }
        }

        return new JsonResponse([
            'hasOverlap' => $hasOverlap,
            'affectedBookings' => $affectedBookings
        ]);
    }

    /**
     * @Route("/cancel-with-vehicle-options", name="cancel_with_vehicle_options", methods={"POST"})
     *
     * @param Request $request
     * @param MergedBookingService $mergedBookingService
     * @param VehicleOccupationRepository $vehicleOccupationRepository
     * @return JsonResponse
     */
    public function cancelWithVehicleOptionsAction(
        Request                     $request,
        MergedBookingService        $mergedBookingService,
        VehicleOccupationRepository $vehicleOccupationRepository
    ): JsonResponse
    {
        $reference = $request->request->get('reference');

        if (!$reference) {
            return new JsonResponse(['success' => false, 'message' => 'Reference is required'], 400);
        }

        try {
            $booking = $mergedBookingService->getBookingInfo($reference);
            if (!$booking) {
                return new JsonResponse(['success' => false, 'message' => 'Booking not found'], 404);
            }

            // Check if the vehicle is already checked out (pickup done)
            if ($booking->isReadyForCheckIn()) {
                return new JsonResponse(['success' => false, 'message' => 'Cannot cancel booking: The vehicle has already been checked out for this booking.'], 403);
            }

            // Get vehicle occupation
            $vehicleOccupation = $vehicleOccupationRepository->findOneBy(['bookingReference' => $reference]);

            $vehicle = null;
            if ($vehicleOccupation && $vehicleOccupation->getVehicle()) {
                $vehicle = $vehicleOccupation->getVehicle();
                $this->entityManager->remove($vehicleOccupation);
            }

            // Change booking status to canceled
            $mergedBookingService->changeStatus($reference, 'canceled');

            // Recharger les infos de booking après changement de statut (pour notification)
            $bookingInfo = $mergedBookingService->getBookingInfo($reference);

            // 1) Notification client (email + WhatsApp) pour statut "canceled"
            try {
                if ($bookingInfo && $bookingInfo->getRenter()) {
                    $renter = $bookingInfo->getRenter();

                    $customerName = method_exists($renter, 'getFullName') ? $renter->getFullName() : (string)$renter;
                    $customerEmail = method_exists($renter, 'getEmail') ? $renter->getEmail() : null;
                    $customerPhone = method_exists($renter, 'getPhone') ? $renter->getPhone() : null;

                    $actionType = 'canceled';
                    $template = 'admin/page/bookings/planning/canceled-notification.html.twig';

                    $templateParams = [
                        'customerName' => $customerName,
                        'reference' => $bookingInfo->getReference(),
                        'pickupDate' => method_exists($bookingInfo, 'getPickupDate') ? $bookingInfo->getPickupDate() : null,
                        'returnDate' => method_exists($bookingInfo, 'getReturnDate') ? $bookingInfo->getReturnDate() : null,
                    ];

                    $context = [
                        'booking' => $bookingInfo,
                        'actionType' => $actionType,
                        'customerPhone' => $customerPhone,
                        'customerEmail' => $customerEmail,
                        'template' => $template,
                        'templateParams' => $templateParams,
                    ];

                    // Email client
                    if ($customerEmail) {
                        try {
                            $emailChannel = $this->notificationChannelResolver->resolve('email', 'planning');
                            $emailChannel->send($context);
                        } catch (\Throwable $e) {
                            // On loggue dans un flash mais on ne bloque pas l'annulation
                            $this->addFlash('error', 'Unable to send email notification: ' . $e->getMessage());
                        }
                    }

                    // WhatsApp client
                    if ($customerPhone) {
                        try {
                            $whatsAppChannel = $this->notificationChannelResolver->resolve('whatsapp', 'planning');
                            $whatsAppChannel->send($context);
                        } catch (\Throwable $e) {
                            $this->addFlash('error', 'Unable to send WhatsApp notification: ' . $e->getMessage());
                        }
                    }
                }
            } catch (\Throwable $e) {
                $this->addFlash('error', 'Unable to send cancellation notification: ' . $e->getMessage());
            }

            // 2) Notification Supplier + RCFA si un véhicule était attribué
            if ($vehicle) {
                try {
                    $this->planningNotificationService->notifySupplierAndRcfaOnVehicleAssignment($bookingInfo, $vehicle, false);
                } catch (\Throwable $e) {
                    $this->addFlash('error', 'Unable to send supplier / RCFA cancellation notification: ' . $e->getMessage());
                }
            }

            // 3) Notification Representative si la réservation annulée est déjà assignée
            try {
                $this->planningNotificationService->notifyRepresentativesOnBookingCanceled($bookingInfo);
            } catch (\Throwable $e) {
                $this->addFlash('error', 'Unable to send representative cancellation notification: ' . $e->getMessage());
            }

            $this->entityManager->flush();

            return new JsonResponse([
                'success' => true,
                'message' => 'Booking canceled successfully'
            ]);

        } catch (Exception $e) {
            return new JsonResponse([
                'success' => false,
                'message' => 'An error occurred: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * @Route("/{reference}/{actionType}/send-notification/{channel}", name="send_notification")
     *
     * @param string $reference
     * @param string $channel
     * @param MergedBookingService $mergedBookingService
     * @return Response
     */
    public function sendNotificationAction(
        string               $reference,
        string               $channel,
        string               $actionType,
        MergedBookingService $mergedBookingService
    ): Response
    {
        $booking = $mergedBookingService->getBookingInfo($reference);
        if (!$booking) {
            throw new NotFoundHttpException(sprintf('Booking with reference %s not found', $reference));
        }

        if ($actionType !== BookingInfo::ACTION_TYPE_PICKUP && $actionType !== BookingInfo::ACTION_TYPE_RETURN) {
            $this->addFlash('error', 'Notification can only be sent for bookings with status Out or In.');
            return $this->redirectToRoute('admin_planning_list');
        }
        try {
            $this->planningNotificationService->notifyCustomerManual($booking, $actionType, $channel);
            $this->addFlash('success', ucfirst($channel) . ' notification sent');
        } catch (Exception $e) {
            $this->addFlash('error', $e->getMessage());
        }

        return $this->redirectToRoute('admin_planning_list');
    }

    /**
     * Envoie les emails de notification au supplier et à RCFA lors de l'allocation/désallocation d'un véhicule
     *
     * @param BookingInfo $booking
     * @param Vehicle $vehicle
     * @param bool $isAllocated true si allocation, false si désallocation
     */
    private function sendVehicleAssignmentNotifications(BookingInfo $booking, Vehicle $vehicle, bool $isAllocated): void
    {
        try {
            $supplier = $vehicle->getSupplier();
            if (!$supplier) {
                return; // Pas de supplier, pas d'email à envoyer
            }

            $supplierEmail = $supplier->getEmail();
            $supplierName = $supplier->getName() ?? 'Supplier';
            $vehicleNumber = $vehicle->getNumber() ?? 'N/A';
            $vehicleModel = ($vehicle->getLegacyModel() ? $vehicle->getLegacyModel()->getFullName() : ($vehicle->getModel() ?? 'N/A'));
            $reference = $booking->getReference();
            $pickupDate = method_exists($booking, 'getPickupDate') ? $booking->getPickupDate() : null;
            $returnDate = method_exists($booking, 'getReturnDate') ? $booking->getReturnDate() : null;

            $templateParams = [
                'supplierName' => $supplierName,
                'vehicleNumber' => $vehicleNumber,
                'vehicleModel' => $vehicleModel,
                'reference' => $reference,
                'pickupDate' => $pickupDate,
                'returnDate' => $returnDate,
            ];

            // Email au supplier
            if ($supplierEmail) {
                try {
                    $supplierTemplate = $isAllocated
                        ? 'admin/page/bookings/planning/supplier-vehicle-allocated-email.html.twig'
                        : 'admin/page/bookings/planning/supplier-vehicle-unallocated-email.html.twig';

                    $supplierSubject = $isAllocated
                        ? sprintf('Vehicle Allocated - Booking %s', $reference)
                        : sprintf('Vehicle Unallocated - Booking %s', $reference);

                    $supplierEmailObj = (new TemplatedEmail())
                        ->from($this->fromAddress)
                        ->to($supplierEmail)
                        ->subject($supplierSubject)
                        ->htmlTemplate($supplierTemplate)
                        ->context($templateParams);

                    $this->mailer->send($supplierEmailObj);
                } catch (\Throwable $e) {
                    $this->addFlash('error', 'Unable to send email notification to supplier: ' . $e->getMessage());
                }
            }

            // Email à RCFA
            $businessLead = $vehicle->getBusinessLead();
            if ($businessLead && $businessLead->getEmail()) {
                $rcfaEmail = $businessLead->getEmail();

                try {
                    $rcfaTemplate = $isAllocated
                        ? 'admin/page/bookings/planning/rcfa-vehicle-allocated-email.html.twig'
                        : 'admin/page/bookings/planning/rcfa-vehicle-unallocated-email.html.twig';

                    $rcfaSubject = $isAllocated
                        ? sprintf('Supplier Booking - Vehicle Allocated - Booking %s', $reference)
                        : sprintf('Supplier Booking - Vehicle Unallocated - Booking %s', $reference);

                    $rcfaEmailObj = (new TemplatedEmail())
                        ->from($this->fromAddress)
                        ->to($rcfaEmail)
                        ->subject($rcfaSubject)
                        ->htmlTemplate($rcfaTemplate)
                        ->context($templateParams);

                    $this->mailer->send($rcfaEmailObj);
                } catch (\Throwable $e) {
                    $this->addFlash('error', 'Unable to send email notification to RCFA: ' . $e->getMessage());
                }
            }
        } catch (\Throwable $e) {
            $this->addFlash('error', 'Unable to send vehicle assignment notifications: ' . $e->getMessage());
        }
    }

} 