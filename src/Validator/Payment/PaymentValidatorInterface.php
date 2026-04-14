<?php

namespace App\Validator\Payment;

use App\Model\Booking\BookingInfo;

interface PaymentValidatorInterface
{
    public function supports(BookingInfo $bookingInfo): bool;

    public function isReadyForPayment(BookingInfo $bookingInfo): bool;
}