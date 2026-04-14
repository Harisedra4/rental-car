<?php

namespace App\Service\Booking\Closure;

use App\Model\Booking\BookingInfo;

class BookingClosureValidator
{
    /**
     * Valide qu'un booking peut être fermé
     *
     * @param BookingInfo|null $bookingInfo
     * @return array ['valid' => bool, 'error' => string|null]
     */
    public function validate(?BookingInfo $bookingInfo): array
    {
        if (!$bookingInfo) {
            return [
                'valid' => false,
                'error' => 'Booking not found'
            ];
        }

        $commonBooking = $bookingInfo->getCommonBooking();

        if (!$commonBooking || !$commonBooking->getReturns() || !$commonBooking->getReturns()->getSignature()) {
            return [
                'valid' => false,
                'error' => 'Cannot close booking: return signature is required'
            ];
        }

        return ['valid' => true, 'error' => null];
    }
}