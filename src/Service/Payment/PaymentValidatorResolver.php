<?php

namespace App\Service\Payment;

use App\Model\Booking\BookingInfo;
use App\Validator\Payment\PaymentValidatorInterface;

class PaymentValidatorResolver
{
    /** @var PaymentValidatorInterface[] */
    private $validators;

    public function __construct(iterable $validators)
    {
        $this->validators = $validators;
    }

    public function getValidator(BookingInfo $bookingInfo): PaymentValidatorInterface
    {
        foreach ($this->validators as $validator) {
            if ($validator->supports($bookingInfo)) {
                return $validator;
            }
        }

        throw new \RuntimeException('No payment validator found for booking');
    }
}