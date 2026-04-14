<?php


namespace App\DTO\Booking;


use App\Legacy\Entity\Car\Car as LegacyCar;
use App\Legacy\Entity\Car\Car;

class BookingUpdateDTO
{
    /**
     * @var \DateTime $pickUpDate
     */
    protected $pickUpDate;

    /**
     * @var \DateTime $returnDate
     */
    protected $returnDate;

    /**
     * @var LegacyCar $car
     */
    protected $car;

    public function __construct(
        \DateTime $pickUpDate,
        \DateTime $returnDate,
        LegacyCar  $car
    ){
        $this->pickUpDate = $pickUpDate;
        $this->returnDate = $returnDate;
        $this->car = $car;
    }

    public static function create(
        \DateTime $pickUpDate,
        \DateTime $returnDate,
        LegacyCar  $car
    ) : self{
        return new self($pickUpDate, $returnDate, $car);
    }

    /**
     * @return \DateTime
     */
    public function getPickUpDate(): \DateTime
    {
        return $this->pickUpDate;
    }

    /**
     * @return \DateTime
     */
    public function getReturnDate(): \DateTime
    {
        return $this->returnDate;
    }

    /**
     * @return LegacyCar
     */
    public function getCar(): LegacyCar
    {
        return $this->car;
    }

    /**
     * @param \DateTime $pickUpDate
     */
    public function setPickUpDate(\DateTime $pickUpDate): self
    {
        $this->pickUpDate = $pickUpDate;

        return $this;
    }

    /**
     * @param \DateTime $returnDate
     */
    public function setReturnDate(\DateTime $returnDate): self
    {
        $this->returnDate = $returnDate;

        return $this;
    }

    /**
     * @param \App\Legacy\Entity\Car\Car $car
     */
    public function setCar(Car $car): self
    {
        $this->car = $car;

        return $this;
    }
}
