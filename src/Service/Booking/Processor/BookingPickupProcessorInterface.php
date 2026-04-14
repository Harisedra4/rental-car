<?php

namespace App\Service\Booking\Processor;

use App\Model\Booking\BookingInfo;

/**
 * Interface for processing booking pickup/checkin operations
 *
 * Implementations should be tagged with 'app.booking_pickup_processor'
 */
interface BookingPickupProcessorInterface
{
    /**
     * Check if this processor supports the given booking type
     *
     * @param BookingInfo $booking
     * @return bool
     */
    public function supports(BookingInfo $booking): bool;

    /**
     * Process pickup/checkin for the booking
     *
     * @param BookingInfo $booking
     * @param array $data Form data containing driver and renter information
     * @return void
     */
    public function process(BookingInfo $booking, array $data): void;
}