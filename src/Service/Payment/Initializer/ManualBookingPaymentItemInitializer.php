<?php

namespace App\Service\Payment\Initializer;

use App\Entity\Payment\PaymentItem;
use App\Model\Booking\BookingInfo;
use App\Model\Booking\ManualBookingInfo;
use App\Service\Payment\PaymentItemInitializerInterface;
use App\Service\Payment\PaymentBillingSyncService;

class ManualBookingPaymentItemInitializer implements PaymentItemInitializerInterface
{
    /**
     * @var PaymentBillingSyncService
     */
    private $syncService;

    public function __construct(PaymentBillingSyncService $syncService)
    {
        $this->syncService = $syncService;
    }

    public function supports(BookingInfo $bookingInfo): bool
    {
        return $bookingInfo instanceof ManualBookingInfo;
    }

    public function initializePaymentItem(
        BookingInfo $bookingInfo,
        PaymentItem $paymentItem,
        string $itemTitle
    ): PaymentItem {
        if (!$bookingInfo instanceof ManualBookingInfo) {
            return $paymentItem;
        }

        $billing = $bookingInfo->getBooking()->getBilling();

        if (!$billing) {
            return $paymentItem;
        }

        $this->syncService->syncPaymentItem($paymentItem, $billing);

        return $paymentItem;
    }
}
