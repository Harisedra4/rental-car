<?php

namespace App\Validator\Pickup;

use App\Model\Booking\BookingInfo;
use App\Model\Booking\RegularBookingInfo;
use App\Service\Booking\RetrieveBookingManager;
use DateTime;
use Symfony\Component\Validator\Exception\ValidatorException;

class RegularBookingPickupValidator implements PickupValidatorInterface
{

    /**
     * @var RetrieveBookingManager
     */
    private $retrieveBookingManager;

    public function __construct(RetrieveBookingManager $retrieveBookingManager)
    {
        $this->retrieveBookingManager = $retrieveBookingManager;
    }

    public function supports(BookingInfo $bookingInfo): bool
    {
        return $bookingInfo instanceof RegularBookingInfo;
    }

    public function isReadyForPickup(BookingInfo $bookingInfo): bool
    {
        $bookingRef = $bookingInfo->getReference();
        $bookingDTO = $this->retrieveBookingManager->getBooking($bookingRef);

        /**
         * Online checking is compulsory before pickup
         */
        if (empty($bookingDTO->getBooking())) {
            throw new ValidatorException('Booking Reference ' . $bookingRef . ' : Online booking is compulsory before pick-up. Kindly proceed for online checkin.');
        }

        /**
         * Pickup date should be for today
         */
//        if (
//            date_diff(
//                $bookingDTO->getLegacyBooking()->getBookingPickup()->getDate(),
//                new DateTime("now")
//            )->days !== 0) {
//            throw new ValidatorException(sprintf('Booking Reference %s : Pickup is not planned for today', $bookingRef));
//        }

        if (!$bookingInfo->getVehicle()){
            throw new ValidatorException(sprintf('Booking Reference %s : Need to have a vehicle number assigned before pickup', $bookingRef));
        }

        return true;
    }
}