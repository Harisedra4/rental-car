<?php

namespace App\Twig;

use Twig\Extension\AbstractExtension;
use Twig\TwigFilter;

class PaymentExtension extends AbstractExtension
{
    private const PAYMENT_METHOD_LABELS = [
        'mur' => 'Cash MUR',
        'pos' => 'POS',
        'online' => 'Online',
        'eur' => 'Cash EUR',
    ];

    public function getFilters(): array
    {
        return [
            new TwigFilter('payment_method_label', [$this, 'getPaymentMethodLabel']),
        ];
    }

    public function getPaymentMethodLabel(?string $paymentMethod): string
    {
        if (null === $paymentMethod) {
            return 'By Card';
        }

        return self::PAYMENT_METHOD_LABELS[$paymentMethod] ?? 'By Card';
    }
}
