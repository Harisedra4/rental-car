<?php

namespace App\Legacy\Entity\Car;


class Car
{
    /**
     * @var CarReference $carReference
     */
    protected $carReference;

    /**
     * @var string $model
     */
    protected $model;

    /**
     * @var string $make
     */
    protected $make;

    /**
     * @var string $mileage
     */
    protected $mileage;

    /**
     * @var string $engineCapacity
     */
    protected $engineCapacity;

    /**
     * @var string $fuel
     */
    protected $fuel;

    /**
     * @var string $body
     */
    protected $body;

    /**
     * @var string $transmission
     */
    protected $transmission;

    /**
     * @var string $priceGroup
     */
    protected $priceGroup;

    /**
     * @var string $cover
     */
    protected $cover;

    /**
     * @var int $quantity
     */
    protected $quantity;

    /**
     * Car constructor.
     *
     * @param CarReference $carReference
     * @param string $model
     * @param string $make
     * @param string $mileage
     * @param string $engineCapacity
     * @param string $fuel
     * @param string $body
     * @param string $transmission
     * @param string $cover
     */
    public function __construct(
        CarReference $carReference,
        string $model,
        string $make,
        string $mileage,
        string $engineCapacity,
        ?string $fuel,
        string $body,
        string $transmission,
        string $cover,
        int $quantity,
        ?string $priceGroup = ''
    ) {
         if (is_null($fuel)) {
            $fuel = 'Petrol';
        }
        
        $this->carReference = $carReference;
        $this->model = $model;
        $this->make = $make;
        $this->mileage = $mileage;
        $this->engineCapacity = $engineCapacity;
        $this->fuel = $fuel;
        $this->body = $body;
        $this->transmission = $transmission;
        $this->priceGroup = $priceGroup;
        $this->cover = $cover;
        $this->quantity = $quantity;
    }

    public function __toString()
    {
        return $this->getMake() . ' - ' . $this->getModel();
    }

    public static function create(
        CarReference $carReference,
        string $model,
        string $make,
        string $mileage,
        string $engineCapacity,
        ?string $fuel,
        string $body,
        string $transmission,
        string $cover,
        int $quantity,
        ?string $priceGroup = ''
    ) {
        if (is_null($fuel)) {
            $fuel = 'Petrol';
        }
        return new self($carReference, $model, $make, $mileage, $engineCapacity, $fuel, $body, $transmission, $cover, $quantity, $priceGroup);
    }

    /**
     * @return \App\Legacy\Entity\Car\CarReference
     */
    public function getCarReference(): \App\Legacy\Entity\Car\CarReference
    {
        return $this->carReference;
    }

    /**
     * @param \App\Legacy\Entity\Car\CarReference $carReference
     */
    public function setCarReference(
      \App\Legacy\Entity\Car\CarReference $carReference
    ): void {
        $this->carReference = $carReference;
    }

    /**
     * @return string
     */
    public function getModel(): string
    {
        return $this->model;
    }

    /**
     * @param string $model
     */
    public function setModel(string $model): void
    {
        $this->model = $model;
    }

    /**
     * @return string
     */
    public function getMake(): string
    {
        return $this->make;
    }

    /**
     * @param string $make
     */
    public function setMake(string $make): void
    {
        $this->make = $make;
    }

    /**
     * @return string
     */
    public function getMileage(): string
    {
        return $this->mileage;
    }

    /**
     * @param string $mileage
     */
    public function setMileage(string $mileage): void
    {
        $this->mileage = $mileage;
    }

    /**
     * @return string
     */
    public function getEngineCapacity(): string
    {
        return $this->engineCapacity;
    }

    /**
     * @param string $engineCapacity
     */
    public function setEngineCapacity(string $engineCapacity): void
    {
        $this->engineCapacity = $engineCapacity;
    }

    /**
     * @return string
     */
    public function getFuel(): string
    {
        return $this->fuel;
    }

    /**
     * @param string $fuel
     */
    public function setFuel(string $fuel): void
    {
        $this->fuel = $fuel;
    }

    /**
     * @return string
     */
    public function getBody(): string
    {
        return $this->body;
    }

    /**
     * @param string $body
     */
    public function setBody(string $body): void
    {
        $this->body = $body;
    }

    /**
     * @return string
     */
    public function getTransmission(): string
    {
        return $this->transmission;
    }

    /**
     * @param string $transmission
     */
    public function setTransmission(string $transmission): void
    {
        $this->transmission = $transmission;
    }

    /**
     * @return string
     */
    public function getCover(): string
    {
        return $this->cover;
    }

    /**
     * @param string $cover
     */
    public function setCover(string $cover): void
    {
        $this->cover = $cover;
    }

    /**
     * @return int
     */
    public function getQuantity(): int
    {
        return $this->quantity;
    }

    /**
     * @param int $quantity
     */
    public function setQuantity(int $quantity): void
    {
        $this->quantity = $quantity;
    }

    public function getPriceGroup(): ?string
    {
        return $this->priceGroup;
    }

    public function setPriceGroup(?string $priceGroup): Car
    {
        $this->priceGroup = $priceGroup;
        return $this;
    }
}
