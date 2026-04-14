<?php

namespace App\Legacy\Entity\Booking;


class BookingReturn
{
    /**
     * @var \DateTime $date
     */
    protected $date;

    /**
     * @var string $location
     */
    protected $location;

    public function __construct(
        \DateTime $date,
        string $location
    ) {
        $this->date = $date;
        $this->location = $location;
    }

    /**
     * @param \DateTime $date
     * @param string $location
     * @return BookingPickup
     */
    public static function create(
        \DateTime $date,
        string $location
    ): self {
        return new self($date, $location);
    }

    /**
     * @return \DateTime
     */
    public function getDate(): \DateTime
    {
        return $this->date;
    }

    /**
     * @param \DateTime $date
     * @return BookingPickup
     */
    public function setDate(\DateTime $date): self
    {
        $this->date = $date;

        return $this;
    }

    /**
     * @return string
     */
    public function getLocation(): string
    {
        return $this->location;
    }

    /**
     * @param string $location
     * @return BookingPickup
     */
    public function setLocation(string $location): self
    {
        $this->location = $location;

        return $this;
    }
}
