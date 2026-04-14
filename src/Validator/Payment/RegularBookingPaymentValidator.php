<?php

namespace App\Validator\Payment;

use App\Model\Booking\BookingInfo;
use App\Model\Booking\RegularBookingInfo;
use App\Service\Booking\RetrieveBookingManager;
use Symfony\Component\Validator\Exception\ValidatorException;

class RegularBookingPaymentValidator implements PaymentValidatorInterface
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

    public function isReadyForPayment(BookingInfo $bookingInfo): bool
    {
        $bookingRef = $bookingInfo->getReference();
        $bookingDTO = $this->retrieveBookingManager->getBooking($bookingRef);

        if (empty($bookingDTO->getBooking())) {
            throw new ValidatorException('Booking Reference ' . $bookingRef . ' : Booking not found.');
        }

        if (!$bookingInfo->getVehicle()) {
            throw new ValidatorException(sprintf('Booking Reference %s : Vehicle must be assigned before payment.', $bookingRef));
        }

        if (is_null($bookingInfo->getCommonBooking()->getPickup())) {
            throw new ValidatorException(sprintf('Booking Reference %s : Pickup must be completed before processing payment.', $bookingRef));
        }

        return true;
    }
}