<?php

namespace App\Service\Pickup;

use App\DTO\CarVerification\CarVerification;
use App\Entity\Booking\BillingItem;
use App\Entity\Booking\BillingItemIdentifier;
use App\Model\Booking\ManualBookingInfo;

class ManualBookingPickupDefaultsApplier
{
    public function apply($bookingInfo, CarVerification $carVerification): void
    {
        if (!$bookingInfo instanceof ManualBookingInfo || !$bookingInfo->getBooking()) {
            return;
        }

        $billing = $bookingInfo->getBooking()->getBilling();
        if (!$billing) {
            return;
        }

        foreach ($billing->getItems() as $item) {
            if (!$item instanceof BillingItem) {
                continue;
            }

            if ((int) $item->getDays() !== 0 || $item->getQuantity() <= 0) {
                continue;
            }

            switch ($item->getItemType()) {
                case BillingItemIdentifier::BABY_SEAT:
                    $carVerification->setBabySeat(true);
                    break;
                case BillingItemIdentifier::GPS:
                    $carVerification->setGps(true);
                    break;
                case BillingItemIdentifier::WIFI:
                    $carVerification->setWifi(true);
                    break;
                case BillingItemIdentifier::ONE_WAY_RETURN:
                    $carVerification->setOneWayReturn(true);
                    $carVerification->setReturnToDifferentLocation(true);
                    break;
                case BillingItemIdentifier::ROOF_RACK:
                    $carVerification->setRoofRack(true);
                    break;
                case BillingItemIdentifier::ODD_HOURS:
                    $carVerification->setOddHours(true);
                    break;
                case BillingItemIdentifier::PRAM:
                    $carVerification->setPrams(true);
                    break;
                case BillingItemIdentifier::ADDITIONAL_DRIVER:
                    $carVerification->setAdditionalDriver(true);
                    break;
            }
        }
    }
}
