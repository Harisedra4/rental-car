<?php

namespace App\Validator\Pickup;

use App\Model\Booking\BookingInfo;
use App\Model\Booking\ManualBookingInfo;
use DateTime;
use Symfony\Component\Validator\Exception\ValidatorException;

class ManualBookingPickupValidator implements PickupValidatorInterface
{

    public function supports(BookingInfo $bookingInfo): bool
    {
        return $bookingInfo instanceof ManualBookingInfo;
    }

    public function isReadyForPickup(BookingInfo $bookingInfo): bool
    {
        $reference = $bookingInfo->getReference();
        if (!$bookingInfo->getVehicle()){
            throw new ValidatorException(sprintf('Booking Reference %s : Need to have a vehicle number assigned before pickup', $reference));
        }


        /**
         * Pickup date should be for today
         */
//        if (
//            date_diff(
//                $bookingInfo->getPickupDate(),
//                new DateTime("now")
//            )->days !== 0) {
//            throw new ValidatorException(sprintf('Booking Reference %s : Pickup is not planned for today', $reference));
//        }

        return true;
    }
}