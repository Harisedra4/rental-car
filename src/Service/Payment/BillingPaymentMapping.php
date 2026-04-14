<?php

namespace App\Service\Payment;

/**
 * Champs Billing (persistés) qui déclenchent une resynchronisation vers Payment.
 * Les lignes BillingItem sont prises en charge via BillingItemListener + postFlush.
 */
class BillingPaymentMapping
{
    /**
     * @return string[]
     */
    public static function getRelevantBillingFields(): array
    {
        return [
            'paymentAtDesk',
            'rcfaFee',
            'digiPlatformPercent',
            'brandFeePercent',
            'depositAmount',
            'insuranceDeposit',
            'paymentModeCardPercent',
            'paymentModeMobipaidPercent',
            'paymentModeFxEuro',
            'paymentModePayNowPercent',
        ];
    }
}
