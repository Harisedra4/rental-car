<?php

namespace App\Service\Booking;

use App\Entity\Booking\Billing;
use App\Entity\Booking\BillingItem;
use App\Entity\Booking\BillingItemIdentifier;

class BillingDefaultItemsInitializer
{
    public function initialize(Billing $billing): void
    {
        if ($billing->getItems()->count() > 0) {
            return;
        }

        foreach (BillingItemIdentifier::all() as $index => $itemType) {
            $item = BillingItem::createForBilling($billing, $itemType, $index);
            $item->setQuantity(0)
                ->setUnitPrice('0.00')
                ->setAmountCashMur('0.00')
                ->setAmountCashEur('0.00')
                ->setAmountPos('0.00')
                ->setAmountOnline('0.00');
            $billing->addItem($item);
        }
    }
}
