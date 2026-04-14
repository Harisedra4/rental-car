<?php

namespace App\DTO\Booking;


use App\Entity\Booking\Booking;
use App\Legacy\Entity\Booking\Booking as LegacyBooking;
use phpDocumentor\Reflection\Types\Self_;

final class BookingDTO
{
    /**
     * @var Booking | null $booking
     */
    protected $booking;

    /**
     * @var LegacyBooking $legacyBooking
     */
    protected $legacyBooking;

    /**
     * @var array $attachments
     */
    protected $attachments;

    /**
     * BookingDTO constructor.
     *
     * @param Booking|null $booking
     * @param LegacyBooking $legacyBooking
     * @param array $attachments
     */
    public function __construct(
      LegacyBooking $legacyBooking,
      ?Booking $booking,
      array $attachments
    ) {
        $this->booking = $booking;
        $this->legacyBooking = $legacyBooking;
        $this->attachments = $attachments;
    }

    public static function create(
        LegacyBooking $legacyBooking,
        ?Booking $booking,
        array $attachments
    ): self {
        return new self($legacyBooking, $booking, $attachments);
    }

    /**
     * @return Booking|null
     */
    public function getBooking(): ?Booking
    {
        return $this->booking;
    }

    /**
     * @return LegacyBooking
     */
    public function getLegacyBooking(): LegacyBooking
    {
        return $this->legacyBooking;
    }

    /**
     * @return array
     */
    public function getAttachments(): array
    {
        return $this->attachments;
    }
}
