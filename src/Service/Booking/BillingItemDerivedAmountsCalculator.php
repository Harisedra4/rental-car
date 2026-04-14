<?php

namespace App\Service\Booking;

use App\Entity\Booking\Billing;
use App\Entity\Booking\BillingItem;

class BillingItemDerivedAmountsCalculator
{
    public function recalculateAll(Billing $billing): void
    {
        foreach ($billing->getItems() as $item) {
            $this->recalculateItem($billing, $item);
        }
    }

    public function recalculateItem(Billing $billing, BillingItem $item): void
    {
        $mur = (float) $item->getAmountCashMur();
        $pctPos = (float) ($billing->getPaymentModeCardPercent() ?? 0);
        $pctOnline = (float) ($billing->getPaymentModeMobipaidPercent() ?? 0);
        $fx = (float) ($billing->getPaymentModeFxEuro() ?? 0);

        $pos = round($mur * $pctPos / 100, 2);
        $online = round($mur * $pctOnline / 100, 2);
        $eur = $fx > 0 ? round($mur / $fx, 2) : 0.0;

        $item->setAmountPos(number_format($pos, 2, '.', ''));
        $item->setAmountOnline(number_format($online, 2, '.', ''));
        $item->setAmountCashEur(number_format($eur, 2, '.', ''));
    }

    /**
     * Met à jour payment @ desk et dépôt (Pay Now) sur la colonne Cash MUR à partir du % Pay Now.
     */
    public function applyPayNowSplitToDeskFields(Billing $billing): void
    {
        $grandMur = $billing->sumAmountCashMur();
        $pct = (float) ($billing->getPaymentModePayNowPercent() ?? 0);
        $payNowMur = round($grandMur * $pct / 100, 2);
        $payAtDeskMur = round($grandMur - $payNowMur, 2);

        $billing->setDepositAmount($payNowMur);
        $billing->setPaymentAtDesk($payAtDeskMur);
    }
}
