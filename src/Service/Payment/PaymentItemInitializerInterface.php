<?php

namespace App\Service\Payment;

use App\Entity\Payment\PaymentItem;
use App\Model\Booking\BookingInfo;

interface PaymentItemInitializerInterface
{
    /**
     * Check if this initializer supports the given BookingInfo
     *
     * @param BookingInfo $bookingInfo
     * @return bool
     */
    public function supports(BookingInfo $bookingInfo): bool;

    /**
     * Initialize a PaymentItem based on the BookingInfo and item title
     *
     * @param BookingInfo $bookingInfo
     * @param PaymentItem $paymentItem
     * @param string $itemTitle
     * @return PaymentItem
     */
    public function initializePaymentItem(
        BookingInfo $bookingInfo,
        PaymentItem $paymentItem,
        string $itemTitle
    ): PaymentItem;
}
