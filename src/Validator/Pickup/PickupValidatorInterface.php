<?php

namespace App\Validator\Pickup;

use App\Model\Booking\BookingInfo;

interface PickupValidatorInterface
{
    public function supports(BookingInfo $bookingInfo): bool;

    public function isReadyForPickup(BookingInfo $bookingInfo): bool;
}