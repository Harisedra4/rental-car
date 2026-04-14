<?php

namespace App\Service\Booking;


use App\DTO\Pagination\Pagination;
use App\Legacy\Repository\Booking\BookingRepository as BookingLegacyRepository;
use App\Legacy\Transformer\Booking\BookingTransformer as BookingLegacyTransformer;
use App\Repository\Booking\BookingRepository;
use App\Legacy\Entity\Booking\Booking as LegacyBooking;


class PaginatedBookingsManager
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
     * Get paginated bookings from legacy database
     *
     * @param int $currentPage
     *
     * @param null|string $pickupDate
     * @param null|string $returnDate
     * @param null|string $bookedDate
     * @param null|string $keyword
     *
     * @return \App\DTO\Pagination\Pagination
     * @throws \Doctrine\DBAL\DBALException
     */
    public function getPaginatedBookings(
        int $currentPage,
        ?string $pickupDate,
        ?string $returnDate,
        ?string $bookedDate,
        ?string $keyword,
        ?string $renter,
        ?int $itemsPerPage = Pagination::ITEM_PER_PAGE,
        ?bool $withCar = false,
        ?array &$bookingReferences = []
    ) {
        return Pagination::create(
            $this->bookingLegacyRepository->getBookings(
                $currentPage,
                $pickupDate,
                $returnDate,
                $bookedDate,
                $keyword,
                $renter,
                $itemsPerPage,
                $withCar,
                $bookingReferences
            ),
            $currentPage,
            $this->bookingLegacyRepository->countBookings(
                $pickupDate,
                $returnDate,
                $bookedDate,
                $keyword,
                $renter
            )
        );
    }
}