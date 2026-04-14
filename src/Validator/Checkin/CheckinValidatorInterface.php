<?php

namespace App\Validator\Checkin;

use App\Model\Booking\BookingInfo;

interface CheckinValidatorInterface
{
    public function supports(BookingInfo $bookingInfo): bool;

    public function isReadyForCheckin(BookingInfo $bookingInfo): bool;
}