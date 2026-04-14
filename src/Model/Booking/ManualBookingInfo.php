<?php

namespace App\Model\Booking;

use App\Entity\Booking\ManualBooking;
use App\Entity\Partner\Partner;
use DateTimeInterface;

class ManualBookingInfo extends BookingInfo
{

    /**
     * @var ManualBooking
     */
    private $booking;

    public function __construct(?ManualBooking $booking = null)
    {
        $this->setType(self::BOOKING_TYPE_MANUAL);
        if ($booking) {
            $this->setBooking($booking)
                ->setVehType($booking->getLegacyCar())
                ->setReference($booking->getReference())
                ->setRenter($booking->getRenter())
                ->setBookingDate($booking->getBookedDate())
                ->setFlight($booking->getFlight())
                ->setBookingStatus($booking->getBookingStatus() ? $booking->getBookingStatus()->getStatus() : 'pending')
            ;
        }
    }

    /**
     * @return ManualBooking
     */
    public function getBooking()
    {
        return $this->booking;
    }

    /**
     * @param ManualBooking $booking
     * @return self
     */
    public function setBooking($booking): self
    {
        $this->booking = $booking;
        return $this;
    }

    public function getDate(): ?DateTimeInterface
    {
        if ($this->getActionType() === self::ACTION_TYPE_PICKUP) {
            return $this->getBooking()->getPickupDate();
        } else {
            return $this->getBooking()->getReturnDate();
        }
    }

    public function getLocation(): ?string
    {
        if ($this->getActionType() === self::ACTION_TYPE_PICKUP) {
            return $this->getBooking()->getPickupLocation();
        } else {
            return $this->getBooking()->getReturnLocation();
        }
    }

    public function getPickupDate(): ?DateTimeInterface
    {
        return $this->getBooking()->getPickupDate();
    }

    public function getReturnDate(): ?DateTimeInterface
    {
        return $this->getBooking()->getReturnDate();
    }

    public function getEditUrl(): ?string
    {
        if (!$this->getUrlGenerator() || !$this->getBooking()) {
            return null;
        }

        return $this->getUrlGenerator()->generate('admin_manual_booking_edit', [
            'bookingRef' => $this->getBooking()->getReference()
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

    public function getPickupInfo(): BookingInfo
    {
        $pickupInfo = parent::getPickupInfo();
        $pickupInfo->setFlight($this->getBooking()->getFlight());

        return $pickupInfo;
    }


    public function getPartner(): ?Partner
    {
        return $this->getBooking()->getPartner();
    }
    public function hasExtraDriver(): bool
    {
        /** @var \App\Entity\Booking\ManualBooking $booking */
        $booking = $this->getBooking();

        return $booking->hasExtraDriver();
    }
}