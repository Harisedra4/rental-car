<?php

namespace App\Service\Booking;

use App\Entity\Booking\BillingItemIdentifier;
use App\Entity\Booking\ManualBooking;
use App\Entity\PaymentLink;

class PaymentLinkService
{

    public function fillAmountField(PaymentLink $entity)
    {
        $booking = $entity->getBooking()->getBooking();
        if (!$booking instanceof ManualBooking){
            return;
        }

        $billing = $booking->getBilling();
        $entity
            ->setInsuranceAmount($billing->getInsuranceDeposit())
            ->setRentalAmount($billing->getGrandTotal())
            ->setServiceAmount((int) round($billing->getLineTotalForType(BillingItemIdentifier::OTHER)));
    }
}