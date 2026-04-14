<?php

namespace App\Service\Pickup;

use App\Model\Booking\BookingInfo;
use App\Validator\Pickup\PickupValidatorInterface;

class PickupValidatorResolver
{
    /** @var PickupValidatorInterface[] */
    private $validators;

    public function __construct(iterable $validators)
    {
        $this->validators = $validators;
    }

    public function getValidator(BookingInfo $bookingInfo): PickupValidatorInterface
    {
        foreach ($this->validators as $validator) {
            if ($validator->supports($bookingInfo)) {
                return $validator;
            }
        }

        throw new \RuntimeException('No pickup validator found for booking');
    }
}