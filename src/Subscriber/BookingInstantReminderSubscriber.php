<?php

namespace App\Subscriber;

use App\Entity\Booking\Booking;
use App\Entity\Booking\ManualBooking;
use App\Constant\BookingStatus as BookingStatusConstant;
use App\Entity\Booking\BookingStatus;
use App\Service\Notification\BookingReminderInstantNotificationService;
use Doctrine\Bundle\DoctrineBundle\EventSubscriber\EventSubscriberInterface;
use Doctrine\ORM\Event\PostUpdateEventArgs;
use Doctrine\ORM\Events;

/**
 * Envoie les rappels pickup/return immédiats après création d'une réservation manuelle si le batch J−N est déjà passé.
 */
class BookingInstantReminderSubscriber implements EventSubscriberInterface
{
    /** @var BookingReminderInstantNotificationService */
    private $instantReminderService;

    public function __construct(BookingReminderInstantNotificationService $instantReminderService)
    {
        $this->instantReminderService = $instantReminderService;
    }

    public function getSubscribedEvents(): array
    {
        return [
            Events::postUpdate,
        ];
    }

    public function postUpdate(PostUpdateEventArgs $args): void
    {
        $entity = $args->getObject();
        if (!$entity instanceof BookingStatus) {
            return;
        }

        if (!($entity->getStatus() === BookingStatusConstant::STATUS_ACCEPTED)){
            return;
        }

        try {
            $this->instantReminderService->sendReminderNotification($entity);
        } catch (\Throwable $e) {
            // Ne pas bloquer la persistance ; logs gérés dans les services si besoin
        }
    }
}
