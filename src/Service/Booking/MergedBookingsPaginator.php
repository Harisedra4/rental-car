<?php

namespace App\Service\Booking;

use App\DTO\Pagination\Pagination;
use App\Entity\Booking\ManualBooking;
use App\Entity\User\Renter;
use App\Legacy\Entity\Booking\Booking;
use App\Legacy\Repository\Booking\BookingRepository as BookingLegacyRepository;
use App\Model\Booking\BookingInfo;
use App\Model\Booking\ManualBookingInfo;
use App\Model\Booking\RegularBookingInfo;
use App\Model\Booking\RentalSaleInfo;
use App\Model\Pagination\Criteria;
use App\Repository\Booking\BookingStatusRepository;
use App\Repository\Booking\ManualBookingRepository;
use App\Repository\PaymentLinkRepository;
use App\Repository\Vehicle\VehicleOccupationRepository;
use App\Service\Booking\BookingStatusSyncService;
use App\Service\Booking\Regular\VehicleTypeService;
use App\Service\Booking\Resolver\CommonBookingResolver;
use App\Utils\CriteriaBuilder;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;

class MergedBookingsPaginator
{
    private $paginatedBookingsManager;
    private $manualBookingRepository;
    private $bookingLegacyRepository;
    private $bookingStatusRepository;
    /**
     * @var VehicleOccupationRepository
     */
    private $vehicleOccupationRepository;
    /**
     * @var UrlGeneratorInterface
     */
    private $urlGenerator;
    /**
     * @var CommonBookingResolver
     */
    private $commonBookingResolver;

    /**
     * @var PaymentLinkRepository
     */
    private $paymentLinkRepository;
    /**
     * @var \App\Service\Booking\BookingStatusSyncService
     */
    private $statusSyncService;
    /**
     * @var VehicleTypeService
     */
    private $vehicleTypeService;

    public function __construct(
        PaginatedBookingsManager    $paginatedBookingsManager,
        ManualBookingRepository     $manualBookingRepository,
        BookingLegacyRepository     $bookingLegacyRepository,
        BookingStatusRepository     $bookingStatusRepository,
        VehicleOccupationRepository $vehicleOccupationRepository,
        UrlGeneratorInterface       $urlGenerator,
        CommonBookingResolver       $commonBookingResolver,
        PaymentLinkRepository       $paymentLinkRepository,
        BookingStatusSyncService    $statusSyncService,
        VehicleTypeService          $vehicleTypeService
    )
    {
        $this->paginatedBookingsManager = $paginatedBookingsManager;
        $this->manualBookingRepository = $manualBookingRepository;
        $this->bookingLegacyRepository = $bookingLegacyRepository;
        $this->bookingStatusRepository = $bookingStatusRepository;
        $this->vehicleOccupationRepository = $vehicleOccupationRepository;
        $this->urlGenerator = $urlGenerator;
        $this->commonBookingResolver = $commonBookingResolver;
        $this->paymentLinkRepository = $paymentLinkRepository;
        $this->statusSyncService = $statusSyncService;
        $this->vehicleTypeService = $vehicleTypeService;
    }

    public function getPaginatedMergedBookings(
        int        $page = 1,
        ?\DateTime $startDate = null,
        ?\DateTime $endDate = null,
        ?string    $keyword = null,
        ?string    $renterId = null,
        ?string    $bookingStatus = null,
        ?string    $vehicleNumber = null,
        ?int       $partnerId = null,
        ?int       $supplierId = null,
        ?int       $businessLeadId = null,
        ?int       $itemsPerPage = 20,
        ?int       $representativeId = null,
        ?string    $assignment = null
    ): Pagination
    {
        $renterType = $paginatedManualBooking = $paginatedBooking = $actualRenterId = null;
        if ($renterId) {
            list($renterType, $actualRenterId) = explode('_', $renterId);
        }

        $allBookings = [];
        $totalItems = 0;

        $criteria = Criteria::fromArray([
            'reference' => $keyword ? CriteriaBuilder::referenceLike($keyword) : null,
            'renter' => $renterType === 'new' ? $actualRenterId : null,
        ]);

        $regularTotal = 0;
        $manualTotal = 0;

        if ($renterType !== 'new') {
            $regularTotal = $this->bookingLegacyRepository->countBookings(
                null,
                null,
                null,
                $keyword,
                $renterType === 'legacy' ? $actualRenterId : null
            );
        }

        if ($renterType !== 'legacy') {
            $manualTotal = $this->manualBookingRepository->getTotalItems($criteria);
        }

        // Calculer la répartition des éléments
        $totalAvailable = $regularTotal + $manualTotal;
        $itemsPerSource = ceil($itemsPerPage / 2);

        // Calculer le nombre d'éléments déjà affichés dans les pages précédentes
        $previousItems = ($page - 1) * $itemsPerPage;

        // Calculer combien d'éléments il reste à afficher pour chaque source
        $remainingRegularItems = max(0, $regularTotal - $previousItems);
        $remainingManualItems = max(0, $manualTotal - $previousItems);

        // Ajuster le nombre d'éléments par source en fonction des totaux disponibles et de la page courante
        $regularItemsToFetch = min($itemsPerSource, $remainingRegularItems);
        $manualItemsToFetch = min($itemsPerSource, $remainingManualItems);

        // Si une source a moins d'éléments que prévu, ajuster l'autre source
        if ($regularItemsToFetch < $itemsPerSource && $remainingManualItems > $manualItemsToFetch) {
            $manualItemsToFetch = min($itemsPerPage - $regularItemsToFetch, $remainingManualItems);
        } elseif ($manualItemsToFetch < $itemsPerSource && $remainingRegularItems > $regularItemsToFetch) {
            $regularItemsToFetch = min($itemsPerPage - $manualItemsToFetch, $remainingRegularItems);
        }

        // Récupérer les réservations régulières
//        if ($renterType !== 'new' && $regularItemsToFetch > 0) {
        $regularItemsToFetch = 10000;
        $bookingReferences = [];
        $paginatedBooking = $this->paginatedBookingsManager->getPaginatedBookings(
            $page,
            null,
            null,
            null,
            $keyword,
            $renterType === 'legacy' ? $actualRenterId : null,
            $regularItemsToFetch,
            true,
            $bookingReferences
        );

        if ($paginatedBooking) {
            $bookingStatuses = [];
            $bookingVehicleTypes = [];
            if (!empty($bookingReferences)) {
                $bookingStatuses = $this->statusSyncService->getOrCreateManyBookingStatus($bookingReferences, $paginatedBooking->getItems());
                $bookingVehicleTypes = $this->vehicleTypeService->getVehicleTypes($bookingReferences, $paginatedBooking->getItems());
            }

            foreach ($paginatedBooking->getItems() as $booking) {
                /** @var Booking $booking */
                $reference = $booking->getBookingReference()->getCode();
                $itemStatus = $bookingStatuses[$reference] ? $bookingStatuses[$reference]->getStatus() : null;

                if ($bookingStatus && $itemStatus !== $bookingStatus) {
                    continue;
                }

                $bookingCommonInfo = new RegularBookingInfo($booking, $itemStatus);
                $this->commonBookingResolver->fillBookingInfo($bookingCommonInfo);
                $bookingCommonInfo->setUrlGenerator($this->urlGenerator);

                // Ajouter le vehicle type si disponible
                if (isset($bookingVehicleTypes[$reference])) {
                    $bookingCommonInfo->setVehType($bookingVehicleTypes[$reference]);
                }

                $outInfo = $bookingCommonInfo->getPickupInfo();
                $inInfo = $bookingCommonInfo->getReturnInfo();

                if ($startDate && $endDate) {
                    if ($booking->getBookingPickup()->getDate() >= $startDate && $booking->getBookingPickup()->getDate() <= $endDate) {
                        $allBookings[$outInfo->getReferenceSuffixed()] = $outInfo;
                    }

                    if ($booking->getBookingReturn()->getDate() >= $startDate && $booking->getBookingReturn()->getDate() <= $endDate) {
                        $allBookings[$inInfo->getReferenceSuffixed()] = $inInfo;
                    }
                } else {
                    $allBookings[$outInfo->getReferenceSuffixed()] = $outInfo;
                    $allBookings[$inInfo->getReferenceSuffixed()] = $inInfo;
                }
            }
        }
//        }

        // Récupérer les réservations manuelles
//        if ($renterType !== 'legacy' && $manualItemsToFetch > 0) {
        $manualItemsToFetch = 10000;
        $paginatedManualBooking = $this->manualBookingRepository->paginateCollection(
            $criteria,
            $page,
            $manualItemsToFetch,
            'admin_planning_list'
        );

        foreach ($paginatedManualBooking->getItems() as $booking) {
            /** @var ManualBooking $booking */
            $bookingReferences[] = $booking->getReference();

            // Filter by planning status if specified
            if ($bookingStatus && (!$booking->getBookingStatus() || $bookingStatus !== $booking->getBookingStatus()->getStatus())) {
                continue;
            }

            $bookingCommonInfo = new ManualBookingInfo($booking);
            $this->commonBookingResolver->fillBookingInfo($bookingCommonInfo);

            $bookingCommonInfo->setUrlGenerator($this->urlGenerator);
            $outInfo = $bookingCommonInfo->getPickupInfo();
            $inInfo = $bookingCommonInfo->getReturnInfo();

            if ($startDate && $endDate) {
                if ($booking->getPickupDate() >= $startDate && $booking->getPickupDate() <= $endDate) {
                    $allBookings[$outInfo->getReferenceSuffixed()] = $outInfo;
                }

                if ($booking->getReturnDate() >= $startDate && $booking->getReturnDate() <= $endDate) {
                    $allBookings[$inInfo->getReferenceSuffixed()] = $inInfo;
                }
            } else {
                $allBookings[$outInfo->getReferenceSuffixed()] = $outInfo;
                $allBookings[$inInfo->getReferenceSuffixed()] = $inInfo;
            }
        }

        $vehicleOccupations = $this->vehicleOccupationRepository->findByBookingReferencesWithVehicle($bookingReferences);
        foreach ($vehicleOccupations as $vehicleOccupation) {
            $bookingReference = $vehicleOccupation->getBookingReference();
            if (isset($allBookings[$bookingReference . '-Return'])) {
                $allBookings[$bookingReference . '-Return']->setVehicle($vehicleOccupation->getVehicle());
            }
            if (isset($allBookings[$bookingReference . '-Pickup'])) {
                $allBookings[$bookingReference . '-Pickup']->setVehicle($vehicleOccupation->getVehicle());
            }
        }

        $paymentLinks = $this->paymentLinkRepository->findByBookingReferences($bookingReferences);
        foreach ($paymentLinks as $paymentLink) {
            $bookingReference = $paymentLink->getBookingRef();
            if (isset($allBookings[$bookingReference . '-Return'])) {
                $allBookings[$bookingReference . '-Return']->setPaymentLink($paymentLink);
            }
            if (isset($allBookings[$bookingReference . '-Pickup'])) {
                $allBookings[$bookingReference . '-Pickup']->setPaymentLink($paymentLink);
            }
        }

       $allBookings = array_values(array_filter($allBookings, function (BookingInfo $booking) use (
            $vehicleNumber,
            $supplierId,
            $businessLeadId,
            $partnerId,
            $representativeId,
            $assignment
       ) {

            if ($vehicleNumber) {
                $vehicle = $booking->getVehicle();
                if (!$vehicle || stripos($vehicle->getNumber(), $vehicleNumber) === false) {
                    return false;
                }
            }
             if ($supplierId) {
                $vehicle = $booking->getVehicle();
                if (!$vehicle || !$vehicle->getSupplier() ||
                    $vehicle->getSupplier()->getId() !== $supplierId) {
                    return false;
                }
            }

            if ($businessLeadId) {
                $vehicle = $booking->getVehicle();
                if (!$vehicle || !$vehicle->getBusinessLead() ||
                    $vehicle->getBusinessLead()->getId() !== $businessLeadId) {
                    return false;
                }
            }

            if ($partnerId) {
                if ($booking->getType() !== BookingInfo::BOOKING_TYPE_MANUAL) {
                    return false;
                }
            }

            if ($representativeId) {
                $job = $booking->getJobAssignment();
                if (!$job || $job->getAssignedRep()->getId() !== $representativeId) {
                    return false;
                }
            }

            if ($assignment === 'assigned' && !$booking->getJobAssignment()) {
                return false;
            }

            if ($assignment === 'unassigned' && $booking->getJobAssignment()) {
                return false;
            }

            return true;
       }));



        // Sort by booked date
        usort($allBookings, function ($a, $b) {
            return $a->getDate() <=> $b->getDate();
        });

        return new Pagination(
            $allBookings,
            $page,
            $totalAvailable,
            $itemsPerPage,
            'admin_planning_list'
        );
    }

    public function getRentalSales(
        ?\DateTime $startDate = null,
        ?\DateTime $endDate = null,
        ?string    $vehicleNumber = null,
        ?int       $supplierId = null
    ): array
    {
        $allBookings = [];
        $bookingReferences = [];

        // Récupérer les réservations régulières
        $paginatedBooking = $this->paginatedBookingsManager->getPaginatedBookings(
            1,
            null,
            null,
            null,
            null,
            null,
            10000,
            true,
            $bookingReferences
        );

        if ($paginatedBooking) {
            $bookingStatuses = [];
            if (!empty($bookingReferences)) {
                $statuses = $this->bookingStatusRepository->findBy(['bookingReference' => $bookingReferences]);
                foreach ($statuses as $status) {
                    $bookingStatuses[$status->getBookingReference()] = $status->getStatus();
                }
            }

            foreach ($paginatedBooking->getItems() as $booking) {
                /** @var Booking $booking */
                $reference = $booking->getBookingReference()->getCode();
                $itemStatus = $bookingStatuses[$reference] ?? null;

                $bookingCommonInfo = new RegularBookingInfo($booking, $itemStatus);
                $this->commonBookingResolver->fillBookingInfo($bookingCommonInfo);

                // Only include bookings within date range
                if ($startDate && $endDate) {
                    $pickupDate = $booking->getBookingPickup()->getDate();
                    $returnDate = $booking->getBookingReturn()->getDate();

                    // Check if booking overlaps with the date range
                    if ($pickupDate <= $endDate && $pickupDate >= $startDate && $returnDate <= $endDate && $returnDate >= $startDate) {
                        $allBookings[$reference] = $bookingCommonInfo;
                    }
                } else {
                    $allBookings[$reference] = $bookingCommonInfo;
                }
            }
        }

        // Récupérer les réservations manuelles
        $criteria = Criteria::fromArray([]);
        $paginatedManualBooking = $this->manualBookingRepository->paginateCollection(
            $criteria,
            1,
            10000,
            'admin_rental_sales_index'
        );

        foreach ($paginatedManualBooking->getItems() as $booking) {
            /** @var ManualBooking $booking */
            $reference = $booking->getReference();
            $bookingReferences[] = $reference;

            $bookingCommonInfo = new ManualBookingInfo($booking);
            $this->commonBookingResolver->fillBookingInfo($bookingCommonInfo);

            // Only include bookings within date range
            if ($startDate && $endDate) {
                $pickupDate = $booking->getPickupDate();
                $returnDate = $booking->getReturnDate();

                // Check if booking overlaps with the date range
                if ($pickupDate <= $endDate && $returnDate >= $startDate) {
                    $allBookings[$reference] = $bookingCommonInfo;
                }
            } else {
                $allBookings[$reference] = $bookingCommonInfo;
            }
        }

        // Attach vehicles to bookings
        $vehicleOccupations = $this->vehicleOccupationRepository->findByBookingReferencesWithVehicle($bookingReferences);
        foreach ($vehicleOccupations as $vehicleOccupation) {
            $bookingReference = $vehicleOccupation->getBookingReference();
            if (isset($allBookings[$bookingReference])) {
                $allBookings[$bookingReference]->setVehicle($vehicleOccupation->getVehicle());
            }
        }

        // Convert BookingInfo to RentalSaleInfo
        $rentalSales = [];
        foreach ($allBookings as $bookingInfo) {
            // Filter by vehicle number if specified
            if ($vehicleNumber) {
                $vehicle = $bookingInfo->getVehicle();
                if (!$vehicle || stripos($vehicle->getNumber(), $vehicleNumber) === false) {
                    continue;
                }
            }

            // Filter by supplier if specified
            if ($supplierId) {
                $vehicle = $bookingInfo->getVehicle();
                if (!$vehicle || !$vehicle->getSupplier() || $vehicle->getSupplier()->getId() != $supplierId) {
                    continue;
                }
            }

            $rentalSaleInfo = new RentalSaleInfo($bookingInfo);

            // Calculate dates
            $checkOutDate = $bookingInfo->getPickupDate();
            $checkInDate = $bookingInfo->getReturnDate();

            $rentalSaleInfo->setCheckOutDate($checkOutDate);
            $rentalSaleInfo->setCheckInDate($checkInDate);

            // Calculate days
            $days = 0;
            if ($checkOutDate && $checkInDate) {
                $interval = $checkOutDate->diff($checkInDate);
                $days = $interval->days;
            }
            $rentalSaleInfo->setDays($days);

            // Get pricing information
            $booking = $bookingInfo->getBooking();
            $grandTotal = $bookingInfo->getCommonBooking() && $bookingInfo->getCommonBooking()->getPayment() ? $bookingInfo->getCommonBooking()->getPayment()->getTotalAmount() : 0;
            $payout = 0;

            if ($booking instanceof ManualBooking) {
                $payout = $booking->getSupplierPayoutTotal() ?? 0;
            }

            $rentalSaleInfo->setTotal($grandTotal);
            $rentalSaleInfo->setPayout($payout);

            // Calculate net and average
            $net = $grandTotal - $payout;
            $rentalSaleInfo->setNet($net);

            $average = $days > 0 ? $net / $days : 0;
            $rentalSaleInfo->setAverage($average);

            $rentalSales[] = $rentalSaleInfo;
        }

        return $rentalSales;
    }
}