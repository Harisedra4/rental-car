<?php

namespace App\Service\Returns;

use App\Model\Booking\BookingInfo;
use App\Validator\Checkin\CheckinValidatorInterface;

class CheckinValidatorResolver
{
    /** @var CheckinValidatorInterface[] */
    private $validators;

    public function __construct(iterable $validators)
    {
        $this->validators = $validators;
    }

    public function getValidator(BookingInfo $bookingInfo): CheckinValidatorInterface
    {
        foreach ($this->validators as $validator) {
            if ($validator->supports($bookingInfo)) {
                return $validator;
            }
        }

        throw new \RuntimeException('No checkin validator found for booking');
    }
}