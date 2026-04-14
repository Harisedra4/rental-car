<?php

namespace App\Legacy\Transformer\Booking;


use App\Legacy\Entity\Booking\Booking;
use App\Legacy\Entity\Booking\BookingPickup;
use App\Legacy\Entity\Booking\BookingReference;
use App\Legacy\Entity\Booking\BookingReturn;
use App\Legacy\Entity\Car\Car;
use App\Legacy\Entity\Extra\Extra;
use App\Legacy\Entity\Renter\Renter;
use App\Legacy\Transformer\Car\CarTransformer;
use App\Legacy\Transformer\Extra\ExtraTransformer;
use App\Legacy\Transformer\Renter\RenterTransformer as LegacyRenterTransformer;
use App\Transformer\Renter\RenterTransformer;

class BookingTransformer
{
    /**
     * @var LegacyRenterTransformer $legacyRenterTransformer
     */
    protected $legacyRenterTransformer;

    /**
     * @var RenterTransformer $renterTransformer
     */
    protected $renterTransformer;

    /**
     * @var CarTransformer $carTransformer
     */
    protected $carTransformer;

    /**
     * @var ExtraTransformer $extraTransformer
     */
    protected $extraTransformer;

    public function __construct(
        LegacyRenterTransformer $legacyRenterTransformer,
        RenterTransformer $renterTransformer,
        CarTransformer $carTransformer,
        ExtraTransformer $extraTransformer
    ) {
        $this->legacyRenterTransformer = $legacyRenterTransformer;
        $this->renterTransformer = $renterTransformer;
        $this->carTransformer = $carTransformer;
        $this->extraTransformer = $extraTransformer;
    }

    public function fromDb(array $properties): Booking
    {
        /**
         * @var Renter $renter
         */
        $renter = $this->legacyRenterTransformer->fromDb($properties);

        /**
         * @var BookingPickup $bookingPickup
         */
        $bookingPickup = BookingPickup::create(
            \DateTime::createFromFormat('U', $properties['pickup_timestamp']),
            $properties['pickup_location']
        );

        /**
         * @var BookingReturn $bookingReturn
         */
        $bookingReturn = BookingReturn::create(
            \DateTime::createFromFormat('U', $properties['return_timestamp']),
            $properties['return_location']
        );

        $bookingDate = \DateTime::createFromFormat('U', $properties['booking_timestamp']);

        /**
         * @var Booking $booking
         */
        $booking = new Booking(
            BookingReference::create($properties['booking_id'], $properties['booking_code']),
            $bookingPickup,
            $bookingReturn,
            $renter,
            $this->getBoolean($properties['is_block']),
            $this->getBoolean($properties['is_cancelled']),
            $bookingDate
        );

        if (isset($properties['car']) && $properties['car']) {
            /**
             * @var Car $car
             */
            $car = $this->carTransformer->fromDb($properties);
            $booking->setCar($car);

        }

        if (isset($properties['extra'])) {
            foreach ($properties['extra'] as $extra) {
                $extra = $this->extraTransformer->fromDb($extra);
                $booking->addExtra($extra);
            }
        }

        return $booking;
    }

    public function toForm(Booking $booking): array
    {
        return $this->renterTransformer->toForm($booking->getRenter());
    }

    /**
     * @param string $value
     * @return bool
     */
    private function getBoolean(string $value): bool
    {
        return $value == "1";
    }

}
