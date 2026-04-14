<?php

namespace App\Service\Booking;

use App\Entity\Booking\Booking;
use App\Model\Booking\BookingInfo;

interface CommonBookingProcessorInterface
{
    public function supports(BookingInfo $bookingInfo): bool;

    public function fillCommonBooking(Booking $booking): ?Booking;
}