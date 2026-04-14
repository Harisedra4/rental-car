<?php

namespace App\Model\Booking;

use App\Legacy\Entity\Booking\Booking;
use DateTimeInterface;

class RegularBookingInfo extends BookingInfo
{
    /**
     * @var Booking
     */
    private $booking;

    public function __construct(?Booking $booking = null, ?string $itemStatus = null)
    {
        $this->setType(self::BOOKING_TYPE_REGULAR);

        if ($booking) {
            $this
                ->setReference($booking->getBookingReference()->getCode())
                ->setRenter($booking->getRenter())
                ->setBookingDate($booking->getBookingDate())
                ->setBooking($booking);

            if ($itemStatus){
                $this->setStatus($itemStatus)
                    ->setBookingStatus($itemStatus);
            }
        }

    }

    /**
     * @return Booking
     */
    public function getBooking()
    {
        return $this->booking;
    }

    /**
     * @param Booking $booking
     * @return self
     */
    public function setBooking($booking): self
    {
        $this->booking = $booking;
        return $this;
    }

    public function getDate(): DateTimeInterface
    {
        if ($this->getActionType() === self::ACTION_TYPE_PICKUP) {
                return $this->getBooking()->getBookingPickup()->getDate();
        } else {
            return $this->getBooking()->getBookingReturn()->getDate();
        }
    }

    public function getLocation(): ?string
    {
        if ($this->getActionType() === self::ACTION_TYPE_PICKUP) {
            return $this->getBooking()->getBookingPickup()->getLocation();
        } else {
            return $this->getBooking()->getBookingReturn()->getLocation();
        }
    }

    public function getPickupDate(): DateTimeInterface
    {
        return $this->getBooking()->getBookingPickup()->getDate();
    }

    public function getReturnDate(): DateTimeInterface
    {
        return $this->getBooking()->getBookingReturn()->getDate();
    }

    public function getEditUrl(): ?string
    {
        if (!$this->getUrlGenerator() || !$this->getBooking()) {
            return null;
        }

        return $this->getUrlGenerator()->generate('admin_bookings_edit', [
            'bookingRef' => $this->getBooking()->getBookingReference()->getCode()
        ]);
    }

    public function getViewUrl(): ?string
    {
        if (!$this->getUrlGenerator() || !$this->getBooking()) {
            return null;
        }

        return $this->getUrlGenerator()->generate('admin_bookings_view', [
            'bookingRef' => $this->getReference()
        ]);
    }

    public function hasExtraDriver(): bool
    {
        return $this->getBooking()->hasExtraDriver();
    }
    public function getExtra(): ?array
    {
        return $this->getBooking()->getExtra();
    }
}