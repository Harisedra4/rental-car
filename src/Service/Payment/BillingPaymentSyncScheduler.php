<?php

namespace App\Service\Payment;

use App\Entity\Booking\Billing;

/**
 * Accumule les Billing à synchroniser vers Payment, vidé une fois en postFlush.
 */
class BillingPaymentSyncScheduler
{
    /**
     * @var Billing[]
     */
    private $billings = [];

    public function schedule(Billing $billing): void
    {
        $key = null !== $billing->getId() ? (string) $billing->getId() : spl_object_hash($billing);
        $this->billings[$key] = $billing;
    }

    /**
     * @return Billing[]
     */
    public function drain(): array
    {
        $out = array_values($this->billings);
        $this->billings = [];

        return $out;
    }
}
