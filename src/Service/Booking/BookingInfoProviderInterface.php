<?php

namespace App\Service\Booking;

use App\Model\Booking\BookingInfo;

interface BookingInfoProviderInterface
{
    public function supports(string $reference): bool;

    public function getBookingInfo(string $reference): ?BookingInfo;
}