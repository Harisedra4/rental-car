<?php

namespace App\Subscriber;

use App\Entity\Driver\Driver;
use App\Service\Booking\RetrieveBookingManager;
use Doctrine\Bundle\DoctrineBundle\EventSubscriber\EventSubscriberInterface;
use Doctrine\ORM\Events;
use Doctrine\Persistence\Event\LifecycleEventArgs;

class DriverSubscriber implements EventSubscriberInterface
{
    /**
     * @var RetrieveBookingManager
     */
    private $retrieveBookingManager;

    public function __construct(RetrieveBookingManager $retrieveBookingManager)
    {
        $this->retrieveBookingManager = $retrieveBookingManager;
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

        if (!$entity instanceof Driver) {
            return;
        }

        $booking = $entity->getBooking();
        if (!$booking) {
            return;
        }

        $bookingRef = $booking->getReference();

        // Determine driver number (1 or 2)
        $drivers = $booking->getDrivers()->toArray();
        $driverNum = array_search($entity, $drivers, true) + 1;

        // Load attachments for this driver
        $attachments = $this->retrieveBookingManager->getAttachments($bookingRef, $driverNum);
        $entity->setAttachments($attachments);
    }
}
