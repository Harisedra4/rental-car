<?php

namespace App\Service\Notification;

use App\Util\DateTimeImmutableHelper;
use DateTimeInterface;

/**
 * Calcule les fenêtres temporelles minute-précises (J+N ±tolérance) pour les rappels pickup/return,
 * avec support du rattrapage des exécutions manquées.
 */
class BookingReminderCalendarWindow
{
    /** @var string */
    private $timezone;

    /** @var int Nombre de jours avant l'événement pour le rappel (ex: 3 pour J+3) */
    private $calendarDaysBeforeEvent;

    /** @var int Tolérance en minutes autour de l'instant exact (ex: 5 pour ±5min) */
    private $minuteTolerance;

    /** @var int Durée du rattrapage en heures (ex: 2 pour rattraper les 2 dernières heures) */
    private $catchupWindowHours;

    public function __construct(
        string $timezone,
        int $calendarDaysBeforeEvent,
        int $minuteTolerance = 5,
        int $catchupWindowHours = 2
    ) {
        $this->timezone = $timezone;
        $this->calendarDaysBeforeEvent = $calendarDaysBeforeEvent;
        $this->minuteTolerance = $minuteTolerance;
        $this->catchupWindowHours = $catchupWindowHours;
    }

    /**
     * Fenêtre minute-précise pour l'instant actuel : J+N ±minuteTolerance.
     * Ex: si runAt = 01/04 12h35 et N=3, retourne 04/04 12h30 → 12h39 (tolérance ±5min).
     *
     * @return array{start:\DateTimeImmutable,end:\DateTimeImmutable}
     */
    public function getEventDayWindowForBatchRun(\DateTimeImmutable $runAt): array
    {
        $tz = new \DateTimeZone($this->timezone);
        $local = $runAt->setTimezone($tz);

        // Calculer l'instant exact J+N
        $targetInstant = $local->modify(sprintf('+%d days', $this->calendarDaysBeforeEvent));

        // Appliquer la tolérance ±minuteTolerance
        $start = $targetInstant->modify(sprintf('-%d minutes', $this->minuteTolerance));
        $end = $targetInstant->modify(sprintf('+%d minutes', $this->minuteTolerance));

        return [
            'start' => $start,
            'end' => $end,
        ];
    }

    /**
     * Fenêtre de rattrapage : cherche les événements J+N correspondant aux N dernières heures.
     * Ex: si runAt = 01/04 12h35, catchupWindowHours=2, retourne 04/04 10h30 → 12h39.
     * Les flags *SentAt dans les repos empêchent automatiquement les doublons.
     *
     * @return array{start:\DateTimeImmutable,end:\DateTimeImmutable}
     */
    public function getCatchupWindowForBatchRun(\DateTimeImmutable $runAt): array
    {
        $tz = new \DateTimeZone($this->timezone);
        $local = $runAt->setTimezone($tz);

        // Instant le plus ancien à rattraper (ex: il y a 2 heures)
        $earliestPast = $local->modify(sprintf('-%d hours', $this->catchupWindowHours));
        $earliestTarget = $earliestPast->modify(sprintf('+%d days', $this->calendarDaysBeforeEvent));

        // Instant actuel projeté J+N
        $latestTarget = $local->modify(sprintf('+%d days', $this->calendarDaysBeforeEvent));

        return [
            'start' => $earliestTarget->modify(sprintf('-%d minutes', $this->minuteTolerance)),
            'end' => $latestTarget->modify(sprintf('+%d minutes', $this->minuteTolerance)),
        ];
    }

    /**
     * Instant du batch planifié minute-précis pour un événement à $eventDate :
     * $eventDate − N jours (avec même heure/minute/seconde).
     * Ex: si eventDate = 04/04 14h25 et N=3, retourne 01/04 14h25.
     */
    public function getScheduledBatchRunForEventDay(\DateTimeInterface $eventDate): \DateTimeImmutable
    {
        $tz = new \DateTimeZone($this->timezone);
        $local = DateTimeImmutableHelper::fromInterface($eventDate)->setTimezone($tz);

        return $local->modify(sprintf('-%d days', $this->calendarDaysBeforeEvent));
    }

}
