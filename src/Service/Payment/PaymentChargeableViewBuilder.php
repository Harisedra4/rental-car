<?php

namespace App\Service\Payment;

use App\Entity\Payment\Payment;

class PaymentChargeableViewBuilder
{
    public function buildFromPayment(?Payment $payment): array
    {
        if (!$payment) {
            return [
                'payAtDeskAmount' => null,
                'ancillaryAmount' => null,
                'rcfaAmount' => null,
                'digiAmount' => null,
                'brandAmount' => null,
                'supplierAmount' => null,
            ];
        }

        return [
            'payAtDeskAmount' => $payment->getAtDesk(),
            'ancillaryAmount' => $payment->getToServiceProvider(),
            'rcfaAmount' => $payment->getRcfaFee(),
            'digiAmount' => $payment->getDigiPlatformFee(),
            'brandAmount' => $payment->getBrandFee(),
            'supplierAmount' => $payment->getToCarSupplier(),
        ];
    }
}
