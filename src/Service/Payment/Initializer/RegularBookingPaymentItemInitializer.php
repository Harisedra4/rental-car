<?php

namespace App\Service\Payment\Initializer;

use App\Entity\Payment\Payment;
use App\Entity\Payment\PaymentItem;
use App\Legacy\Entity\Extra\Collection\ExtraPriceCollection;
use App\Legacy\Entity\Extra\Extra;
use App\Legacy\Entity\Extra\ExtraPrice;
use App\Legacy\Repository\Extra\ExtraPriceRepository as LegacyExtraPriceRepository;
use App\Model\Booking\BookingInfo;
use App\Model\Booking\RegularBookingInfo;
use App\Service\Payment\PaymentItemInitializerInterface;

class RegularBookingPaymentItemInitializer implements PaymentItemInitializerInterface
{
    /**
     * @var LegacyExtraPriceRepository
     */
    private $legacyExtraPriceRepository;

    public function __construct(LegacyExtraPriceRepository $legacyExtraPriceRepository)
    {
        $this->legacyExtraPriceRepository = $legacyExtraPriceRepository;
    }

    public function supports(BookingInfo $bookingInfo): bool
    {
        return $bookingInfo instanceof RegularBookingInfo;
    }

    public function initializePaymentItem(
        BookingInfo $bookingInfo,
        PaymentItem $paymentItem,
        string $itemTitle
    ): PaymentItem {
        if ($itemTitle === Payment::PAYMENT_ITEM_DAYS) {
            return $this->setPaymentItemDays($bookingInfo, $paymentItem);
        }

        $extraPrices = $this->legacyExtraPriceRepository->getExtras();
        return $this->setPaymentExtra($bookingInfo, $paymentItem, $extraPrices, $itemTitle);
    }

    private function setPaymentItemDays(
        BookingInfo $bookingInfo,
        PaymentItem $paymentItem
    ): PaymentItem {
        $from = $bookingInfo->getPickupDate()->getTimestamp();
        $to = $bookingInfo->getReturnDate()->getTimestamp();
        $allDays = @range($from, $to, 60*60*24);

        $days = count($allDays);

        ($days > 0) ?
          $paymentItem->setQuantity((int) $days) :
          $paymentItem->setQuantity(1)
        ;

        return $paymentItem;
    }

    private function setPaymentExtra(
        BookingInfo $bookingInfo,
        PaymentItem $paymentItem,
        ExtraPriceCollection $extraPriceCollection,
        string $extraName
    ): PaymentItem {
        $hasExtraprice = $extraPriceCollection->getExtraPrice($extraName);

        /**
         * Add unit price
         */
        if ($hasExtraprice instanceof ExtraPrice) {
            $paymentItem->setRate($hasExtraprice->getPrice());
        }

        /**
         * Add quantity
         */
        if ($bookingInfo instanceof RegularBookingInfo && !is_null($bookingInfo->getBooking()->getExtra())) {
            $hasExtra = array_filter($bookingInfo->getBooking()->getExtra(), function(Extra $extra) use ($extraName){
                return $extra->getName() == $extraName;
            });

            if (is_array($hasExtra) && count($hasExtra) > 0) {
                /**
                 * @var Extra $extra
                 */
                $extra = array_pop($hasExtra);
                $paymentItem->setQuantity($extra->getQuantity());
            }
        }

        return $paymentItem;
    }
}
