<?php

namespace App\Constant;

class BookingStatus
{
    public const STATUS_PENDING = 'pending';
    public const STATUS_ACCEPTED = 'accepted';
    public const STATUS_BLOCKED = 'blocked';
    public const STATUS_DECLINED = 'declined';
    public const STATUS_CANCELED = 'canceled';
    public const STATUS_CHECKED_OUT = 'checked_out';
    public const STATUS_CHECKED_IN = 'checked_in';
    public const STATUS_COMPLETED = 'completed';
    public const STATUS_CLOSED = 'closed';
    public const STATUS_LAPSED = 'lapsed';

    public const ALL_STATUSES = [
        self::STATUS_PENDING,
        self::STATUS_ACCEPTED,
        self::STATUS_BLOCKED,
        self::STATUS_DECLINED,
        self::STATUS_CANCELED,
        self::STATUS_CHECKED_OUT,
        self::STATUS_CHECKED_IN,
        self::STATUS_COMPLETED,
        self::STATUS_LAPSED,
        self::STATUS_CLOSED
    ];

    /**
     * Statuts considérés comme "terminaux" (ne peuvent plus changer)
     */
    public const TERMINAL_STATUSES = [
        self::STATUS_COMPLETED,
        self::STATUS_CANCELED,
        self::STATUS_DECLINED,
        self::STATUS_CLOSED
    ];

    /**
     * Statuts considérés comme "actifs" (booking en cours)
     */
    public const ACTIVE_STATUSES = [
        self::STATUS_ACCEPTED,
        self::STATUS_CHECKED_OUT,
        self::STATUS_CHECKED_IN
    ];

    /**
     * Vérifie si un statut est valide
     *
     * @param string $status
     * @return bool
     */
    public static function isValid(string $status): bool
    {
        return in_array($status, self::ALL_STATUSES, true);
    }

    /**
     * Vérifie si un statut est terminal
     *
     * @param string $status
     * @return bool
     */
    public static function isTerminal(string $status): bool
    {
        return in_array($status, self::TERMINAL_STATUSES, true);
    }

    /**
     * Vérifie si un statut est actif
     *
     * @param string $status
     * @return bool
     */
    public static function isActive(string $status): bool
    {
        return in_array($status, self::ACTIVE_STATUSES, true);
    }

    /**
     * Retourne le libellé d'un statut
     *
     * @param string $status
     * @return string
     */
    public static function getLabel(string $status): string
    {
        $labels = [
            self::STATUS_PENDING => 'Pending',
            self::STATUS_ACCEPTED => 'Accepted',
            self::STATUS_BLOCKED => 'Blocked',
            self::STATUS_DECLINED => 'Declined',
            self::STATUS_CANCELED => 'Cancelled',
            self::STATUS_CHECKED_OUT => 'Checked Out',
            self::STATUS_CHECKED_IN => 'Checked In',
            self::STATUS_COMPLETED => 'Completed',
            self::STATUS_LAPSED => 'Lapsed',
            self::STATUS_CLOSED => 'Closed',
        ];

        return $labels[$status] ?? ucfirst($status);
    }
}