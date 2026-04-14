<?php

namespace App\Service\Payment;

use App\Entity\Booking\Billing;
use App\Entity\Booking\BillingItem;
use App\Entity\Booking\BillingItemIdentifier;
use App\Entity\Payment\Payment;
use App\Entity\Payment\PaymentItem;

class PaymentBillingSyncService
{
    public function syncPaymentFromBilling(Payment $payment, Billing $billing): void
    {
        foreach ($payment->getItems() as $paymentItem) {
            $this->syncPaymentItem($paymentItem, $billing);
        }

        PaymentManager::updatePaymentFieldsFromBilling($payment, $billing);
    }

    public function syncPaymentItem(PaymentItem $paymentItem, Billing $billing): void
    {
        $billingItem = $this->resolveBillingItemForPaymentTitle((string) $paymentItem->getTitle(), $billing);
        if (!$billingItem) {
            $paymentItem->setQuantity(0);
            $paymentItem->setRate(0);

            return;
        }

        $days = (int) ($billingItem->getDays() ?? 0);
        $baseQuantity = (int) ($billingItem->getQuantity() ?? 0);
        $quantity = max(1, $days) * max(1, $baseQuantity);
        $rate = (int) round((float) $billingItem->getUnitPrice());
        $paymentItem->setQuantity($quantity);
        $paymentItem->setRate($rate);
    }

    private function resolveBillingItemForPaymentTitle(string $paymentItemTitle, Billing $billing): ?BillingItem
    {
        $map = [
            Payment::PAYMENT_ITEM_DAYS => BillingItemIdentifier::RENTAL,
            Payment::PAYMENT_ITEM_HOURS => BillingItemIdentifier::ODD_HOURS,
            Payment::PAYMENT_ITEM_DRIVER_ADD => BillingItemIdentifier::ADDITIONAL_DRIVER,
            Payment::PAYMENT_ITEM_BABY_SEAT => BillingItemIdentifier::BABY_SEAT,
            Payment::PAYMENT_ITEM_GPS => BillingItemIdentifier::GPS,
            Payment::PAYMENT_ITEM_WIFI => BillingItemIdentifier::WIFI,
            Payment::PAYMENT_ITEM_ONE_WAY_RETURN => BillingItemIdentifier::ONE_WAY_RETURN,
            Payment::PAYMENT_ITEM_ROOF_RACK => BillingItemIdentifier::ROOF_RACK,
            Payment::PAYMENT_ITEM_PRAM => BillingItemIdentifier::PRAM,
            Payment::PAYMENT_ITEM_OTHER => BillingItemIdentifier::OTHER,
        ];

        if (!isset($map[$paymentItemTitle])) {
            return null;
        }

        return $billing->getItemByType($map[$paymentItemTitle]);
    }

    public function hasRelevantBillingChanges(array $changeSet): bool
    {
        $relevantFields = BillingPaymentMapping::getRelevantBillingFields();

        foreach ($relevantFields as $field) {
            if (isset($changeSet[$field])) {
                return true;
            }
        }

        return false;
    }
}
