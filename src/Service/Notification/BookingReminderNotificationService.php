<?php

namespace App\Service\Notification;

use App\Legacy\Repository\Booking\BookingRepository as LegacyBookingRepository;
use App\Repository\Booking\ManualBookingRepository;
use App\Util\DateTimeImmutableHelper;
use Doctrine\ORM\EntityManagerInterface;

/**
 * Envoi minute-précis : rappels pickup/return pour l'instant J+N ±tolérance (fuseau booking_reminder.timezone),
 * où N = calendar_days_before_event (ex. 3 → rappel le 1er 12h35 pour un événement le 4 à 12h35).
 * Inclut aussi le rattrapage des N dernières heures pour gérer les échecs d'exécution.
 */
class BookingReminderNotificationService
{
    private $manualBookingRepository;
    private $legacyBookingRepository;
    private $dispatchService;
    private $calendarWindow;
    private $entityManager;

    /** @var string */
    private $reminderTimezone;

    public function __construct(
        ManualBookingRepository $manualBookingRepository,
        LegacyBookingRepository $legacyBookingRepository,
        BookingReminderDispatchService $dispatchService,
        BookingReminderCalendarWindow $calendarWindow,
        EntityManagerInterface $entityManager,
        string $bookingReminderTimezone
    ) {
        $this->manualBookingRepository = $manualBookingRepository;
        $this->legacyBookingRepository = $legacyBookingRepository;
        $this->dispatchService = $dispatchService;
        $this->calendarWindow = $calendarWindow;
        $this->entityManager = $entityManager;
        $this->reminderTimezone = $bookingReminderTimezone;
    }

    /**
     * @return array{processed:int, email_sent:int, whatsapp_sent:int, skipped:int, failed:int}
     */
    public function sendPickupReminders(?\DateTimeInterface $now = null): array
    {
        $now = $this->normalizeRunTime($now);

        // Fenêtre minute-précise pour l'instant actuel + rattrapage des dernières heures
        $catchupBounds = $this->calendarWindow->getCatchupWindowForBatchRun($now);

        $manualBookings = $this->manualBookingRepository->findBookingsNeedingPickupReminder(
            $catchupBounds['start'],
            $catchupBounds['end']
        );
        $legacyRefs = $this->legacyBookingRepository->findBookingCodesNeedingPickupReminder(
            $catchupBounds['start'],
            $catchupBounds['end']
        );

        $refs = [];
        foreach ($manualBookings as $manualBooking) {
            $refs[] = $manualBooking->getReference();
        }
        $refs = array_values(array_unique(array_merge($refs, $legacyRefs)));

        return $this->sendRemindersForReferences('pickup_reminder', $refs, $catchupBounds['start'], $catchupBounds['end'], $now);
    }

    /**
     * @return array{processed:int, email_sent:int, whatsapp_sent:int, skipped:int, failed:int}
     */
    public function sendReturnReminders(?\DateTimeInterface $now = null): array
    {
        $now = $this->normalizeRunTime($now);

        // Fenêtre minute-précise pour l'instant actuel + rattrapage des dernières heures
        $catchupBounds = $this->calendarWindow->getCatchupWindowForBatchRun($now);

        $manualBookings = $this->manualBookingRepository->findBookingsNeedingReturnReminder(
            $catchupBounds['start'],
            $catchupBounds['end'],
            $now
        );
        $legacyRefs = $this->legacyBookingRepository->findBookingCodesNeedingReturnReminder(
            $catchupBounds['start'],
            $catchupBounds['end'],
            $now
        );

        $refs = [];
        foreach ($manualBookings as $manualBooking) {
            $refs[] = $manualBooking->getReference();
        }
        $refs = array_values(array_unique(array_merge($refs, $legacyRefs)));

        return $this->sendRemindersForReferences('return_reminder', $refs, $catchupBounds['start'], $catchupBounds['end'], $now);
    }

    /**
     * @param string[] $references
     *
     * @return array{processed:int, email_sent:int, whatsapp_sent:int, skipped:int, failed:int}
     */
    private function sendRemindersForReferences(
        string $notificationType,
        array $references,
        \DateTimeImmutable $windowStart,
        \DateTimeImmutable $windowEnd,
        \DateTimeImmutable $runAt
    ): array {
        $stats = [
            'processed' => 0,
            'email_sent' => 0,
            'whatsapp_sent' => 0,
            'skipped' => 0,
            'failed' => 0,
        ];

        foreach ($references as $reference) {
            ++$stats['processed'];

            $r = $this->dispatchService->dispatchForReference(
                $reference,
                $notificationType,
                $windowStart,
                $windowEnd,
                $runAt,
                true
            );

            if ($r['skipped']) {
                ++$stats['skipped'];
            } elseif ($r['failed']) {
                ++$stats['failed'];
            } else {
                if ($r['email_sent']) {
                    ++$stats['email_sent'];
                }
                if ($r['whatsapp_sent']) {
                    ++$stats['whatsapp_sent'];
                }
            }
        }

        $this->entityManager->flush();

        return $stats;
    }

    private function normalizeRunTime(?\DateTimeInterface $now): \DateTimeImmutable
    {
        $base = $now ? DateTimeImmutableHelper::fromInterface($now) : new \DateTimeImmutable();

        return $base->setTimezone(new \DateTimeZone($this->reminderTimezone));
    }
}
