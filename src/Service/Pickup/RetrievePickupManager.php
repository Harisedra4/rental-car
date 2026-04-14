<?php

namespace App\Service\Pickup;


use App\DTO\Booking\BookingDTO;
use App\Legacy\Entity\Booking\Booking as BookingLegacy;
use App\Legacy\Repository\Booking\BookingRepository as BookingLegacyRepository;
use App\Legacy\Transformer\Booking\BookingTransformer as BookingLegacyTransformer;
use App\Repository\Booking\BookingRepository;

class RetrievePickupManager
{
    /**
     * @var BookingLegacyRepository $bookingLegacyRepository
     */
    protected $bookingLegacyRepository;

    /**
     * @var BookingRepository $bookingRepository
     */
    protected $bookingRepository;

    /**
     * @var BookingLegacyTransformer $bookingLegacyTransformer
     */
    protected $bookingLegacyTransformer;

    public function __construct(
      BookingLegacyRepository $bookingLegacyRepository,
      BookingLegacyTransformer $bookingLegacyTransformer,
      BookingRepository $bookingRepository
    ) {
        $this->bookingLegacyRepository = $bookingLegacyRepository;
        $this->bookingLegacyTransformer = $bookingLegacyTransformer;
        $this->bookingRepository = $bookingRepository;
    }

    /**
     * Get pickup for the day
     *
     * @param null|string $dateFrom
     * @param null|string $dateTo
     *
     * @return array
     * @throws \Doctrine\DBAL\DBALException
     */
    public function getPickup(?string $dateFrom = null, ?string $dateTo = null): array
    {
        $dateFrom = (is_null($dateFrom)) ?
            new \DateTime() :
            new \DateTime($dateFrom)
        ;

        $dateTo = (is_null($dateTo)) ?
          new \DateTime() :
          new \DateTime($dateTo)
        ;

        $legacyBookings = ($dateFrom == $dateTo) ?
            $this->bookingLegacyRepository->getPickupByDate($dateFrom) :
            $this->bookingLegacyRepository->getPickupForPeriod($dateFrom, $dateTo)
        ;

        $pickups = array_map(function(BookingLegacy $legacyBooking) {
            $booking = $this->bookingRepository->findOneBy([
                'reference' => $legacyBooking->getBookingReference()->getCode()
            ]);

            return BookingDTO::create(
                $legacyBooking,
                $booking,
                []
            );

        }, $legacyBookings);

        return $pickups;
    }
}
