<?php

namespace App\Service\Returns;


use App\DTO\Booking\BookingDTO;
use App\Legacy\Entity\Booking\Booking as BookingLegacy;
use App\Legacy\Repository\Booking\BookingRepository as BookingLegacyRepository;
use App\Legacy\Transformer\Booking\BookingTransformer as BookingLegacyTransformer;
use App\Repository\Booking\BookingRepository;
use DateTime;
use Doctrine\DBAL\DBALException;

class RetrieveReturnsManager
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
     * Get return for the day
     *
     * @return array
     * @throws DBALException
     */
    public function getReturns(?string $dateFrom = null, ?string $dateTo = null): array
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
          $this->bookingLegacyRepository->getReturnsByDate($dateFrom) :
          $this->bookingLegacyRepository->getReturnsForPeriod($dateFrom, $dateTo)
        ;

        $returns = array_map(function(BookingLegacy $legacyBooking) {
            $booking = $this->bookingRepository->findOneBy([
                'reference' => $legacyBooking->getBookingReference()->getCode()
            ]);

            return BookingDTO::create(
                $legacyBooking,
                $booking,
                []
            );

        }, $legacyBookings);

        return $returns;
    }
}
