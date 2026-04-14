<?php

namespace App\Service\Booking\Closure;

use App\Constant\BookingStatus;
use App\Service\Booking\MergedBookingService;

class BookingClosureService
{
    /**
     * @var MergedBookingService
     */
    private $mergedBookingService;

    /**
     * @var BookingClosureValidator
     */
    private $validator;

    /**
     * @var BookingClosureEmailService
     */
    private $emailService;

    public function __construct(
        MergedBookingService $mergedBookingService,
        BookingClosureValidator $validator,
        BookingClosureEmailService $emailService
    ) {
        $this->mergedBookingService = $mergedBookingService;
        $this->validator = $validator;
        $this->emailService = $emailService;
    }

    /**
     * Ferme un booking
     *
     * @param string $bookingRef
     */
    public function closeBooking(string $bookingRef)
    {
        $this->mergedBookingService->changeStatus($bookingRef, BookingStatus::STATUS_CLOSED);
    }
    public function sendAgreementEmail($bookingInfo): void
    {
        $this->emailService->sendAgreementEmail($bookingInfo);
    }
}