<?php

namespace App\Service\Payment\Resolver;

use App\Entity\Payment\PaymentItem;
use App\Model\Booking\BookingInfo;
use App\Service\Payment\PaymentItemInitializerInterface;

class PaymentItemInitializerResolver
{
    /**
     * @var PaymentItemInitializerInterface[]
     */
    private $initializers;

    /**
     * @param iterable $initializers
     */
    public function __construct(iterable $initializers)
    {
        $this->initializers = $initializers;
    }

    /**
     * Resolve and initialize a PaymentItem based on BookingInfo type
     *
     * @param BookingInfo $bookingInfo
     * @param PaymentItem $paymentItem
     * @param string $itemTitle
     * @return PaymentItem
     */
    public function resolve(
        BookingInfo $bookingInfo,
        PaymentItem $paymentItem,
        string $itemTitle
    ): PaymentItem {
        foreach ($this->initializers as $initializer) {
            if ($initializer->supports($bookingInfo)) {
                return $initializer->initializePaymentItem($bookingInfo, $paymentItem, $itemTitle);
            }
        }

        // If no initializer supports this BookingInfo, return the item as-is
        return $paymentItem;
    }
}
