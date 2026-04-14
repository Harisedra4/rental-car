<?php

namespace App\Validator\Checkin;

use App\Model\Booking\BookingInfo;
use App\Model\Booking\ManualBookingInfo;
use DateTime;
use Symfony\Component\Validator\Exception\ValidatorException;

class ManualBookingCheckinValidator implements CheckinValidatorInterface
{

    public function supports(BookingInfo $bookingInfo): bool
    {
        return $bookingInfo instanceof ManualBookingInfo;
    }

    public function isReadyForCheckin(BookingInfo $bookingInfo): bool
    {
        $reference = $bookingInfo->getReference();
        if (!$bookingInfo->getCommonBooking()->getPickup()){
            throw new ValidatorException(sprintf('Booking Reference %s : Need to checkout before checkin', $reference));
        }

//        if (
//            date_diff(
//                $bookingInfo->getReturnDate(),
//                new DateTime("now")
//            )->days !== 0) {
//            throw new ValidatorException(sprintf('Booking Reference %s : Return is not planned for today', $reference));
//        }

        return true;
    }
}