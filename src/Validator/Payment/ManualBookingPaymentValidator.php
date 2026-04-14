<?php

namespace App\Validator\Payment;

use App\Model\Booking\BookingInfo;
use App\Model\Booking\ManualBookingInfo;
use Symfony\Component\Validator\Exception\ValidatorException;

class ManualBookingPaymentValidator implements PaymentValidatorInterface
{
    public function supports(BookingInfo $bookingInfo): bool
    {
        return $bookingInfo instanceof ManualBookingInfo;
    }

    public function isReadyForPayment(BookingInfo $bookingInfo): bool
    {
        $reference = $bookingInfo->getReference();

        if (!$bookingInfo->getVehicle()) {
            throw new ValidatorException(sprintf('Booking Reference %s : Vehicle must be assigned before payment.', $reference));
        }

        $booking = $bookingInfo->getCommonBooking();
        if (is_null($booking->getPickup())) {
            throw new ValidatorException(sprintf('Booking Reference %s : Pickup must be completed before processing payment.', $reference));
        }

        return true;
    }
}