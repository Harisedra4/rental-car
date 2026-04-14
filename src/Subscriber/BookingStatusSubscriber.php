<?php

namespace App\Subscriber;

use App\Constant\BookingStatus as BookingStatusConstant;
use App\Entity\Booking\BookingStatus;
use App\Entity\Booking\ManualBooking;
use App\Repository\Vehicle\VehicleOccupationRepository;
use App\Service\Booking\MergedBookingService;
use DateTime;
use Doctrine\Bundle\DoctrineBundle\EventSubscriber\EventSubscriberInterface;
use Doctrine\ORM\Events;
use Doctrine\Persistence\Event\LifecycleEventArgs;
use Exception;

class BookingStatusSubscriber implements EventSubscriberInterface
{
    /**
     * @var VehicleOccupationRepository
     */
    private $vehicleOccupationRepository;

    /**
     * @var MergedBookingService
     */
    private $mergedBookingService;

    public function __construct(
        VehicleOccupationRepository $vehicleOccupationRepository,
        MergedBookingService $mergedBookingService
    ) {
        $this->vehicleOccupationRepository = $vehicleOccupationRepository;
        $this->mergedBookingService = $mergedBookingService;
    }

    public function getSubscribedEvents(): array
    {
        return [
            Events::postLoad,
        ];
    }

    public function postLoad(LifecycleEventArgs $args): void
    {
        $entity = $args->getObject();

        if (!$entity instanceof BookingStatus) {
            return;
        }

        // Only check for "pending" and "accepted" bookings
        if (!in_array($entity->getStatus(), [BookingStatusConstant::STATUS_PENDING, BookingStatusConstant::STATUS_ACCEPTED])) {
            return;
        }

        // Get BookingInfo for any type of booking (Regular or Manual)
        try {
            $bookingInfo = $this->mergedBookingService->getBookingInfo($entity->getBookingReference());
        } catch (Exception $e) {
            // If booking not found, skip
            return;
        }

        if (!$bookingInfo) {
            return;
        }

        // Check if vehicle is assigned
        $vehicleOccupation = $this->vehicleOccupationRepository->findOneBy([
            'bookingReference' => $entity->getBookingReference()
        ]);

        // If vehicle is already assigned, don't change status
        if ($vehicleOccupation && $vehicleOccupation->getVehicle()) {
            return;
        }

        $pickupDate = $bookingInfo->getPickupDate();
        $now = new DateTime();

        if ($pickupDate < $now) {
            $daysSincePickup = $now->diff($pickupDate)->days;
            if ($daysSincePickup > 7) {
                $entity->setStatus(BookingStatusConstant::STATUS_LAPSED);
            }
        }
    }
}
