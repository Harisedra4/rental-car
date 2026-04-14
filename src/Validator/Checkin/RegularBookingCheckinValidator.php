<?php

namespace App\Validator\Checkin;

use App\Model\Booking\BookingInfo;
use App\Model\Booking\RegularBookingInfo;
use DateTime;
use Symfony\Component\Validator\Exception\ValidatorException;

class RegularBookingCheckinValidator implements CheckinValidatorInterface
{

    public function supports(BookingInfo $bookingInfo): bool
    {
        return $bookingInfo instanceof RegularBookingInfo;
    }

    public function isReadyForCheckin(BookingInfo $bookingInfo): bool
    {
        $bookingRef = $bookingInfo->getReference() ?? '';

        if (is_null($bookingInfo->getCommonBooking())) {
            throw new ValidatorException(sprintf('Booking Reference %s : Error with return.', $bookingRef));
        }

        if (is_null($bookingInfo->getCommonBooking()->getPickup())) {
            throw new ValidatorException(sprintf('Booking Reference %s : Need to checkout before checkin', $bookingRef));
        }

//        if (
//            date_diff(
//                $bookingInfo->getReturnDate(),
//                new DateTime("now")
//            )->days !== 0) {
//            throw new ValidatorException(sprintf('Booking Reference %s : Return is not planned for today', $bookingRef));
//        }

        return true;
    }
}