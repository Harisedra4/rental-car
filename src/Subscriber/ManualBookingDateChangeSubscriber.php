<?php

namespace App\Subscriber;

use App\Constant\BookingStatus;
use App\Entity\Booking\ManualBooking;
use App\Service\Notification\BookingReminderInstantNotificationService;
use Doctrine\Bundle\DoctrineBundle\EventSubscriber\EventSubscriberInterface;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\Event\PostUpdateEventArgs;
use Doctrine\ORM\Event\PreUpdateEventArgs;
use Doctrine\ORM\Events;

/**
 * Subscriber Doctrine qui détecte les changements de dates sur les ManualBooking
 * et délègue l'envoi des notifications à BookingReminderInstantNotificationService
 * (notifications d'édition de dates, alignées sur le flux admin legacy).
 */
class ManualBookingDateChangeSubscriber implements EventSubscriberInterface
{
    private $entityManager;

    /** @var BookingReminderInstantNotificationService */
    private $instantReminderService;

    /** @var \SplObjectStorage<ManualBooking, array> Données capturées en preUpdate (old/new dates) */
    private $capturedChanges;

    public function __construct(
        EntityManagerInterface $entityManager,
        BookingReminderInstantNotificationService $instantReminderService
    ) {
        $this->entityManager = $entityManager;
        $this->instantReminderService = $instantReminderService;
        $this->capturedChanges = new \SplObjectStorage();
    }

    public function getSubscribedEvents(): array
    {
        return [
            Events::preUpdate,
            Events::postUpdate,
        ];
    }

    public function preUpdate(PreUpdateEventArgs $args): void
    {
        $entity = $args->getObject();
        if (!$entity instanceof ManualBooking) {
            return;
        }

        if (!$this->capturedChanges->contains($entity)) {
            $this->capturedChanges[$entity] = [
                'oldPickup' => null,
                'newPickup' => null,
                'oldReturn' => null,
                'newReturn' => null,
            ];
        }
        $data = $this->capturedChanges[$entity];
        $this->captureFieldChange($args, 'pickupDate', $data, 'oldPickup', 'newPickup');
        $this->captureFieldChange($args, 'returnDate', $data, 'oldReturn', 'newReturn');
        $this->capturedChanges[$entity] = $data;
    }

    public function postUpdate(PostUpdateEventArgs $args): void
    {
        $entity = $args->getObject();
        if (!$entity instanceof ManualBooking) {
            return;
        }

        $data = $this->capturedChanges->contains($entity) ? $this->capturedChanges[$entity] : [];
        $this->capturedChanges->detach($entity);
        $this->reactivateBookingIfNeeded($entity, $data);
        $this->processDateChanges($entity, $data);
    }

    private function captureFieldChange(
        PreUpdateEventArgs $args,
        string $fieldName,
        array &$data,
        string $oldKey,
        string $newKey
    ): void {
        if ($args->hasChangedField($fieldName)) {
            $oldValue = $args->getOldValue($fieldName);
            $newValue = $args->getNewValue($fieldName);
            $data[$oldKey] = $oldValue instanceof \DateTimeInterface ? clone $oldValue : $oldValue;
            $data[$newKey] = $newValue instanceof \DateTimeInterface ? clone $newValue : $newValue;
        }
    }

    private function reactivateBookingIfNeeded(ManualBooking $booking, array $data): void
    {
        $hasDateChanged = (($data['oldPickup'] ?? null) !== null || ($data['newPickup'] ?? null) !== null)
            || (($data['oldReturn'] ?? null) !== null || ($data['newReturn'] ?? null) !== null);
        $bookingStatus = $booking->getBookingStatus();

        if (
            $hasDateChanged &&
            $bookingStatus &&
            $bookingStatus->getStatus() === BookingStatus::STATUS_LAPSED &&
            $booking->getPickupDate() > (new \DateTime())->setTime(0, 0, 0)
        ) {
            $bookingStatus->setStatus(BookingStatus::STATUS_PENDING);
            $this->entityManager->persist($bookingStatus);
            $this->entityManager->flush();
        }
    }

    private function processDateChanges(ManualBooking $booking, array $data): void
    {
        $hasPickupChange = ($data['oldPickup'] ?? null) !== null && ($data['newPickup'] ?? null) !== null;
        $hasReturnChange = ($data['oldReturn'] ?? null) !== null && ($data['newReturn'] ?? null) !== null;

        if ($hasPickupChange || $hasReturnChange) {
            $this->instantReminderService->notifyAfterManualBookingDateChange($booking, $data);
        }
    }
}
