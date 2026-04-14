<?php

namespace App\Legacy\Entity\Booking;


use App\Legacy\Entity\Car\Car;
use App\Legacy\Entity\Extra\Extra;
use App\Legacy\Entity\Renter\Renter;
use DateTime;

class Booking
{

    /**
     * @var BookingReference $bookingReference
     */
    protected $bookingReference;

    /**
     * @var BookingPickup $bookingPickup
     */
    protected $bookingPickup;

    /**
     * @var BookingReturn $bookingReturn
     */
    protected $bookingReturn;

    /**
     * @var Renter $renter
     */
    protected $renter;

    /**
     * @var bool $isBlock
     */
    protected $isBlock;

    /**
     * @var bool $isCancelled
     */
    protected $isCancelled;

    /**
     * @var Car $car
     */
    protected $car;

    /**
     * @var array $extra
     */
    protected $extra;

    /**
     * @var DateTime $bookingDate
     */
    protected $bookingDate;

    /**
     * Booking constructor.
     * @param BookingReference $bookingReference
     * @param BookingPickup $bookingPickup
     * @param BookingReturn $bookingReturn
     * @param Renter $renter
     * @param bool $isBlock
     * @param bool $isCancelled
     * @param DateTime $bookingDate
     */
    public function __construct(
        BookingReference $bookingReference,
        BookingPickup $bookingPickup,
        BookingReturn $bookingReturn,
        Renter $renter,
        bool $isBlock,
        bool $isCancelled,
        DateTime $bookingDate
    ) {
        $this->bookingReference = $bookingReference;
        $this->bookingPickup = $bookingPickup;
        $this->bookingReturn = $bookingReturn;
        $this->renter = $renter;
        $this->isBlock = $isBlock;
        $this->isCancelled = $isCancelled;
        $this->bookingDate = $bookingDate;
    }

    /**
     * @return BookingReference
     */
    public function getBookingReference(): BookingReference
    {
        return $this->bookingReference;
    }

    /**
     * @param BookingReference $bookingReference
     */
    public function setBookingReference(BookingReference $bookingReference): void
    {
        $this->bookingReference = $bookingReference;
    }

    /**
     * @return BookingPickup
     */
    public function getBookingPickup(): BookingPickup
    {
        return $this->bookingPickup;
    }

    /**
     * @param BookingPickup $bookingPickup
     */
    public function setBookingPickup(BookingPickup $bookingPickup): void
    {
        $this->bookingPickup = $bookingPickup;
    }

    /**
     * @return BookingReturn
     */
    public function getBookingReturn(): BookingReturn
    {
        return $this->bookingReturn;
    }

    /**
     * @param BookingReturn $bookingReturn
     */
    public function setBookingReturn(BookingReturn $bookingReturn): void
    {
        $this->bookingReturn = $bookingReturn;
    }

    /**
     * @return Renter
     */
    public function getRenter(): Renter
    {
        return $this->renter;
    }

    /**
     * @param Renter $renter
     */
    public function setRenter(Renter $renter): void
    {
        $this->renter = $renter;
    }

    /**
     * @return bool
     */
    public function isBlock(): bool
    {
        return $this->isBlock;
    }

    /**
     * @param bool $isBlock
     */
    public function setIsBlock(bool $isBlock): void
    {
        $this->isBlock = $isBlock;
    }

    /**
     * @return bool
     */
    public function isCancelled(): bool
    {
        return $this->isCancelled;
    }

    /**
     * @param bool $isCancelled
     */
    public function setIsCancelled(bool $isCancelled): void
    {
        $this->isCancelled = $isCancelled;
    }

    /**
     * @return Car
     */
    public function getCar(): ?Car
    {
        return $this->car;
    }

    /**
     * @param Car $car
     */
    public function setCar(Car $car): void
    {
        $this->car = $car;
    }

    /**
     * @return array
     */
    public function getExtra(): ?array
    {
        return $this->extra;
    }

    /**
     * @param array $extra
     */
    public function setExtra(array $extra): void
    {
        $this->extra = $extra;
    }

    /**
     * @param Extra $extra
     */
    public function addExtra(Extra $extra)
    {
        $this->extra[] = $extra;
    }

    public function hasExtraDriver(): bool
    {
        if (is_null($this->extra)) {
            return false;
        }

        return count(array_filter($this->extra, function(Extra $extra) {
            return $extra->getName() == Extra::EXTRA_ADDITIONAL_DRIVER;
        })) > 0;
    }
    /**
     * @return DateTime
     */
    public function getBookingDate(): DateTime
    {
        return $this->bookingDate;
    }

    /**
     * @param DateTime $bookingDate
     */
    public function setBookingDate(DateTime $bookingDate): void
    {
        $this->bookingDate = $bookingDate;
    }
}
