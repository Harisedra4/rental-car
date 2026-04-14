<?php

namespace App\Service\Notification;

use App\Constant\BookingStatus as BookingStatusConstant;
use App\Entity\Booking\Booking;
use App\Entity\Booking\BookingStatus;
use App\Entity\Booking\ManualBooking;
use App\Model\Booking\BookingInfo;
use App\Service\Booking\MergedBookingService;
use App\Util\DateTimeImmutableHelper;
use Doctrine\ORM\EntityManagerInterface;

/**
 * Rappels pickup/return immédiats : création après fenêtre batch, ou changement de dates.
 * Un rappel instantané n'est envoyé que si l'événement (pickup ou retour) est dans les prochaines
 * {@see $instantReminderHorizonHours} heures (config : booking_reminder.instant_reminder_horizon_hours).
 *
 * Les emails partent tout de suite ; les WhatsApp passent par la queue Wasender (rate limiting).
 */
class BookingReminderInstantNotificationService
{
    private $dispatchService;
    private $mergedBookingService;
    private $entityManager;
    private $bookingEditDateChangeNotificationService;

    /** @var string */
    private $reminderTimezone;

    /** @var int Fenêtre « prochaines heures » pour un envoi instantané pickup/return */
    private $instantReminderHorizonHours;

    public function __construct(
        BookingReminderDispatchService $dispatchService,
        MergedBookingService $mergedBookingService,
        EntityManagerInterface $entityManager,
        BookingEditDateChangeNotificationService $bookingEditDateChangeNotificationService,
        string $bookingReminderTimezone,
        int $instantReminderHorizonHours
    ) {
        $this->dispatchService = $dispatchService;
        $this->mergedBookingService = $mergedBookingService;
        $this->entityManager = $entityManager;
        $this->bookingEditDateChangeNotificationService = $bookingEditDateChangeNotificationService;
        $this->reminderTimezone = $bookingReminderTimezone;
        $this->instantReminderHorizonHours = $instantReminderHorizonHours;
    }

    /**
     * Après première persistance (résa acceptée) : rappels manqués si l'événement est très proche
     * (≤ horizon) et toujours futur. Ne modifie pas les flags si aucun envoi n'est tenté.
     *
     * @return array{pickup:bool,return:bool} au moins un canal envoyé par type
     */
    public function sendReminderNotification(BookingStatus $bookingStatus): array
    {
        $result = ['pickup' => false, 'return' => false];
        $ref = $bookingStatus->getBookingReference();
        if (!$ref) {
            return $result;
        }

        $bookingInfo = $this->mergedBookingService->getBookingInfo($ref);
        if (!$bookingInfo || !$bookingInfo->getCommonBooking()) {
            return $result;
        }

        $common = $bookingInfo->getCommonBooking();
        $manual = $bookingInfo->getBooking() instanceof ManualBooking ? $bookingInfo->getBooking() : null;
        $now = $this->now();

        $result['pickup'] = $this->attemptInstantPickupReminder($bookingInfo, $ref, $common, $manual, $now, false);
        $result['return'] = $this->attemptInstantReturnReminder($bookingInfo, $ref, $common, $manual, $now, false);

        $this->entityManager->flush();

        return $result;
    }

    /**
     * Après modification des dates (ManualBooking) : réinitialise les flags sur les axes modifiés,
     * envoie un rappel instantané par axe si la nouvelle date est dans l'horizon, puis notification
     * d'édition (anti-doublon client si un rappel instantané est parti sur un axe modifié).
     *
     * @param array{oldPickup:?\DateTimeInterface,newPickup:?\DateTimeInterface,oldReturn:?\DateTimeInterface,newReturn:?\DateTimeInterface} $data
     *
     * @return array{pickup:bool,return:bool}
     */
    public function notifyAfterManualBookingDateChange(ManualBooking $booking, array $data): array
    {
        $result = ['pickup' => false, 'return' => false];
        $ref = $booking->getReference();
        if (!$ref) {
            return $result;
        }

        $bookingInfo = $this->mergedBookingService->getBookingInfo($ref);
        if (!$bookingInfo || !$bookingInfo->getCommonBooking() || !$bookingInfo->getRenter()) {
            return $result;
        }

        $common = $bookingInfo->getCommonBooking();
        $manual = $bookingInfo->getBooking() instanceof ManualBooking ? $bookingInfo->getBooking() : null;

        $oldPickup = $data['oldPickup'] ?? $booking->getPickupDate();
        $newPickup = $data['newPickup'] ?? $booking->getPickupDate();
        $oldReturn = $data['oldReturn'] ?? $booking->getReturnDate();
        $newReturn = $data['newReturn'] ?? $booking->getReturnDate();

        if (!$oldPickup instanceof \DateTimeInterface || !$newPickup instanceof \DateTimeInterface
            || !$oldReturn instanceof \DateTimeInterface || !$newReturn instanceof \DateTimeInterface) {
            return $result;
        }

        $pickupChanged = ($data['oldPickup'] ?? null) !== null && ($data['newPickup'] ?? null) !== null;
        $returnChanged = ($data['oldReturn'] ?? null) !== null && ($data['newReturn'] ?? null) !== null;

        $now = $this->now();

        if ($pickupChanged) {
            $this->dispatchService->clearPickupReminderFlags($common, $manual);
            $result['pickup'] = $this->attemptInstantPickupReminder($bookingInfo, $ref, $common, $manual, $now, true);
        }
        if ($returnChanged) {
            $this->dispatchService->clearReturnReminderFlags($common, $manual);
            $result['return'] = $this->attemptInstantReturnReminder($bookingInfo, $ref, $common, $manual, $now, true);
        }

        $status = $bookingInfo->getBookingStatus();
        $isAfterCheckout = $status === BookingStatusConstant::STATUS_CHECKED_OUT;

        $notifyClient = !(($pickupChanged && $result['pickup']) || ($returnChanged && $result['return']));

        $this->bookingEditDateChangeNotificationService->notifyDateChange(
            $bookingInfo,
            $oldPickup,
            $oldReturn,
            $newPickup,
            $newReturn,
            $isAfterCheckout,
            $notifyClient
        );

        $this->entityManager->flush();

        return $result;
    }

    /**
     * @return array{pickup:bool,return:bool}
     */
    public function notifyAfterLegacyBookingDateChange(BookingInfo $bookingInfo, bool $pickupChanged, bool $returnChanged): array
    {
        $result = ['pickup' => false, 'return' => false];
        $ref = $bookingInfo->getReference();
        if (!$ref || !$bookingInfo->getCommonBooking()) {
            return $result;
        }

        $common = $bookingInfo->getCommonBooking();
        $manual = $bookingInfo->getBooking() instanceof ManualBooking ? $bookingInfo->getBooking() : null;
        $now = $this->now();

        if ($pickupChanged) {
            $this->dispatchService->clearPickupReminderFlags($common, $manual);
            $result['pickup'] = $this->attemptInstantPickupReminder($bookingInfo, $ref, $common, $manual, $now, true);
        }

        if ($returnChanged) {
            $this->dispatchService->clearReturnReminderFlags($common, $manual);
            $result['return'] = $this->attemptInstantReturnReminder($bookingInfo, $ref, $common, $manual, $now, true);
        }

        $this->entityManager->flush();

        return $result;
    }

    /**
     * Événement futur et dans les {@see $instantReminderHorizonHours} prochaines heures (fuseau métier).
     */
    private function isEventWithinInstantReminderHorizon(\DateTimeInterface $eventDate, \DateTimeImmutable $now): bool
    {
        $tz = new \DateTimeZone($this->reminderTimezone);
        $eventLocal = DateTimeImmutableHelper::fromInterface($eventDate)->setTimezone($tz);
        $nowLocal = $now->setTimezone($tz);
        $eventTs = $eventLocal->getTimestamp();
        $nowTs = $nowLocal->getTimestamp();
        if ($eventTs <= $nowTs) {
            return false;
        }
        $horizonSec = $this->instantReminderHorizonHours * 3600;

        return ($eventTs - $nowTs) <= $horizonSec;
    }

    private function attemptInstantPickupReminder(
        BookingInfo $bookingInfo,
        string $ref,
        Booking $common,
        ?ManualBooking $manual,
        \DateTimeImmutable $now,
        bool $flagsAlreadyCleared
    ): bool {
        $pickupDate = $bookingInfo->getPickupInfo()->getDate();
        if (!$pickupDate instanceof \DateTimeInterface) {
            return false;
        }
        if (!$this->isEventWithinInstantReminderHorizon($pickupDate, $now)) {
            return false;
        }
        if (!$this->dispatchService->isEligibleForInstantReminder($bookingInfo, 'pickup_reminder', $now)) {
            return false;
        }
        if (!$flagsAlreadyCleared) {
            $this->dispatchService->clearPickupReminderFlags($common, $manual);
        }

        $r = $this->dispatchService->dispatchForReference(
            $ref,
            'pickup_reminder',
            $now,
            $now,
            $now,
            false
        );

        return $r['email_sent'] || $r['whatsapp_sent'];
    }

    private function attemptInstantReturnReminder(
        BookingInfo $bookingInfo,
        string $ref,
        Booking $common,
        ?ManualBooking $manual,
        \DateTimeImmutable $now,
        bool $flagsAlreadyCleared
    ): bool {
        $returnDate = $bookingInfo->getReturnInfo()->getDate();
        if (!$returnDate instanceof \DateTimeInterface) {
            return false;
        }
        if (!$this->isEventWithinInstantReminderHorizon($returnDate, $now)) {
            return false;
        }
        if (!$this->dispatchService->isEligibleForInstantReminder($bookingInfo, 'return_reminder', $now)) {
            return false;
        }
        if (!$flagsAlreadyCleared) {
            $this->dispatchService->clearReturnReminderFlags($common, $manual);
        }

        $r = $this->dispatchService->dispatchForReference(
            $ref,
            'return_reminder',
            $now,
            $now,
            $now,
            false
        );

        return $r['email_sent'] || $r['whatsapp_sent'];
    }

    private function now(): \DateTimeImmutable
    {
        return (new \DateTimeImmutable())->setTimezone(new \DateTimeZone($this->reminderTimezone));
    }
}
