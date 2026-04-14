<?php

namespace App\Service\Booking\Provider;

use App\Model\Booking\BookingInfo;
use App\Model\Booking\ManualBookingInfo;
use App\Repository\Booking\ManualBookingRepository;
use App\Service\Booking\BookingInfoProviderInterface;

class ManualBookingInfoProvider implements BookingInfoProviderInterface
{

    /**
     * @var ManualBookingRepository
     */
    private $manualBookingRepository;

    public function __construct(ManualBookingRepository $manualBookingRepository)
    {
        $this->manualBookingRepository = $manualBookingRepository;
    }

    public function supports(string $reference): bool
    {
        return (bool) $this->manualBookingRepository->findOneBy(['reference' => $reference]);
    }

    public function getBookingInfo(string $reference): ?BookingInfo
    {
        $booking = $this->manualBookingRepository->findOneBy(['reference' => $reference]);
        return $booking ? new ManualBookingInfo($booking) : null;
    }
}