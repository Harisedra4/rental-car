<?php

namespace App\Service\Booking\Provider;

use App\Entity\Booking\Booking;
use App\Model\Booking\BookingInfo;
use App\Model\Booking\ManualBookingInfo;
use App\Repository\Booking\BookingRepository;
use App\Repository\Booking\ManualBookingRepository;
use App\Service\Booking\BookingInfoProviderInterface;
use App\Service\Booking\CommonBookingProcessorInterface;
use Doctrine\ORM\EntityManagerInterface;

class ManualCommonBookingProcessor implements CommonBookingProcessorInterface
{

    /**
     * @var ManualBookingRepository
     */
    private $manualBookingRepository;
    /**
     * @var EntityManagerInterface
     */
    private $entityManager;
    /**
     * @var BookingRepository
     */
    private $bookingRepository;

    public function __construct(ManualBookingRepository $manualBookingRepository, EntityManagerInterface $entityManager, BookingRepository $bookingRepository)
    {
        $this->manualBookingRepository = $manualBookingRepository;
        $this->entityManager = $entityManager;
        $this->bookingRepository = $bookingRepository;
    }

    public function supports(BookingInfo $bookingInfo): bool
    {
        return $bookingInfo instanceof ManualBookingInfo;
    }

    public function fillCommonBooking(Booking $booking): ?Booking
    {
        return $booking;
    }
}