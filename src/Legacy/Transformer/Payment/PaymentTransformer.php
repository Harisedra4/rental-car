<?php

namespace App\Legacy\Transformer\Payment;


use App\Legacy\Entity\Booking\BookingReference;
use App\Legacy\Entity\Payment\Payment;

class PaymentTransformer
{
    public function fromDb(array $properties): Payment
    {
        return Payment::build(
            BookingReference::create($properties['booking_id'], $properties['booking_code']),
            $this->cleanAmount($properties['grand_total']),
            $this->cleanAmount($properties['total_pay_now']),
            $this->cleanAmount($properties['total_pay_later'])
        );
    }

    /**
     * Clean currency amount
     *
     * @param string $amount
     * @return int
     */
    private function cleanAmount(string $amount): int
    {
        $amount = trim(str_replace(['Rs.', 'Rs', 'rs', ','], '', $amount));

        return (int) $amount;
    }
}
