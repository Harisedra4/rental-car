<?php

namespace App\DTO\CarVerification;

use Symfony\Component\HttpFoundation\File\File;

final class CarVerification
{

    /**
     * @var int $odometer
     */
    private $odometer;

    /**
     * @var string $comment
     */
    private $comment;

    /**
     * @var File|null $file
     */
    private $file;

    /**
     * @var bool $spareWheel
     */
    private $spareWheel;

    /**
     * @var bool $liftingJack
     */
    private $liftingJack;

    /**
     * @var bool $toolKit
     */
    private $toolKit;

    /**
     * @var bool $aerial
     */
    private $aerial;

    /**
     * @var bool $fireExtinguisher
     */
    private $fireExtinguisher;

    /**
     * @var bool $cigaretteLighter
     */
    private $cigaretteLighter;

    /**
     * @var bool $wheelDisk
     */
    private $wheelDisk;

    /**
     * @var bool $triangle
     */
    private $triangle;

    /**
     * @var bool $fuel
     */
    private $fuel;

    /**
     * @var bool $roofRack
     */
    private $roofRack;

    /**
     * @var bool $babySeat
     */
    private $babySeat;

    /**
     * @var bool $prams
     */
    private $prams;

    /**
     * @var bool $gps
     */
    private $gps;

    /**
     * @var bool $wifi
     */
    private $wifi;

    /**
     * @var bool $oneWayReturn
     */
    private $oneWayReturn;

    /**
     * @var bool $oddHours
     */
    private $oddHours;

    /**
     * @var bool $additionalDriver
     */
    private $additionalDriver;

    /**
     * @var bool $returnToDifferentLocation
     */
    private $returnToDifferentLocation;

    /**
     * @var string $registrationNumber
     */
    private $registrationNumber;

    public function __construct()
    {
        $this->odometer = 0;
        $this->spareWheel = false;
        $this->liftingJack = false;
        $this->toolKit = false;
        $this->aerial = false;
        $this->fireExtinguisher = false;
        $this->cigaretteLighter = false;
        $this->wheelDisk = false;
        $this->triangle = false;
        $this->fuel = false;
        $this->roofRack = false;
        $this->babySeat = false;
        $this->prams = false;
        $this->gps = false;
        $this->wifi = false;
        $this->oneWayReturn = false;
        $this->oddHours = false;
        $this->additionalDriver = false;
        $this->returnToDifferentLocation = false;
    }

    public static function create(
        int $odometer,
        string $comment,
        bool $spareWheel,
        bool $liftingJack,
        bool $toolKit,
        bool $aerial,
        bool $fireExtinguisher,
        bool $cigaretteLighter,
        bool $wheelDisk,
        bool $triangle,
        bool $fuel,
        bool $roofRack,
        bool $babySeat,
        bool $prams,
        bool $gps,
        bool $wifi,
        bool $oneWayReturn,
        bool $oddHours,
        bool $additionalDriver,
        bool $returnToDifferentLocation,
        ?string $registrationNumber
    ): self {
        $verification = new self();

        $verification
            ->setOdometer($odometer)
            ->setComment($comment)
            ->setSpareWheel($spareWheel)
            ->setLiftingJack($liftingJack)
            ->setToolKit($toolKit)
            ->setAerial($aerial)
            ->setFireExtinguisher($fireExtinguisher)
            ->setCigaretteLighter($cigaretteLighter)
            ->setWheelDisk($wheelDisk)
            ->setTriangle($triangle)
            ->setFuel($fuel)
            ->setRoofRack($roofRack)
            ->setBabySeat($babySeat)
            ->setPrams($prams)
            ->setGps($gps)
            ->setWifi($wifi)
            ->setOneWayReturn($oneWayReturn)
            ->setOddHours($oddHours)
            ->setAdditionalDriver($additionalDriver)
            ->setReturnToDifferentLocation($returnToDifferentLocation)
        ;

        if (!is_null($registrationNumber)) {
            $verification->setRegistrationNumber($registrationNumber);
        }

        return $verification;
    }

    /**
     * @return int
     */
    public function getOdometer(): int
    {
        return $this->odometer;
    }

    /**
     * @param int $odometer
     * @return CarVerification
     */
    public function setOdometer(int $odometer): self
    {
        $this->odometer = $odometer;

        return $this;
    }

    /**
     * @return string
     */
    public function getComment(): ?string
    {
        return $this->comment;
    }

    /**
     * @param string|null $comment
     * @return CarVerification
     */
    public function setComment(?string $comment): self
    {
        $this->comment = $comment;

        return $this;
    }

    /**
     * @return File|null
     */
    public function getFile(): ?File
    {
        return $this->file;
    }

    /**
     * @param File|null $file
     * @return CarVerification
     */
    public function setFile(?File $file): self
    {
        $this->file = $file;

        return $this;
    }

    /**
     * @return bool
     */
    public function isSpareWheel(): bool
    {
        return $this->spareWheel;
    }

    /**
     * @param bool $spareWheel
     * @return CarVerification
     */
    public function setSpareWheel(bool $spareWheel): self
    {
        $this->spareWheel = $spareWheel;

        return $this;
    }

    /**
     * @return bool
     */
    public function isLiftingJack(): bool
    {
        return $this->liftingJack;
    }

    /**
     * @param bool $liftingJack
     * @return CarVerification
     */
    public function setLiftingJack(bool $liftingJack): self
    {
        $this->liftingJack = $liftingJack;

        return $this;
    }

    /**
     * @return bool
     */
    public function isToolKit(): bool
    {
        return $this->toolKit;
    }

    /**
     * @param bool $toolKit
     * @return CarVerification
     */
    public function setToolKit(bool $toolKit): self
    {
        $this->toolKit = $toolKit;

        return $this;
    }

    /**
     * @return bool
     */
    public function isAerial(): bool
    {
        return $this->aerial;
    }

    /**
     * @param bool $aerial
     * @return CarVerification
     */
    public function setAerial(bool $aerial): self
    {
        $this->aerial = $aerial;

        return $this;
    }

    /**
     * @return bool
     */
    public function isFireExtinguisher(): bool
    {
        return $this->fireExtinguisher;
    }

    /**
     * @param bool $fireExtinguisher
     * @return CarVerification
     */
    public function setFireExtinguisher(bool $fireExtinguisher): self
    {
        $this->fireExtinguisher = $fireExtinguisher;

        return $this;
    }

    /**
     * @return bool
     */
    public function isCigaretteLighter(): bool
    {
        return $this->cigaretteLighter;
    }

    /**
     * @param bool $cigaretteLighter
     * @return CarVerification
     */
    public function setCigaretteLighter(bool $cigaretteLighter): self
    {
        $this->cigaretteLighter = $cigaretteLighter;

        return $this;
    }

    /**
     * @return bool
     */
    public function isWheelDisk(): bool
    {
        return $this->wheelDisk;
    }

    /**
     * @param bool $wheelDisk
     * @return CarVerification
     */
    public function setWheelDisk(bool $wheelDisk): self
    {
        $this->wheelDisk = $wheelDisk;

        return $this;
    }

    /**
     * @return bool
     */
    public function isTriangle(): bool
    {
        return $this->triangle;
    }

    /**
     * @param bool $triangle
     * @return CarVerification
     */
    public function setTriangle(bool $triangle): self
    {
        $this->triangle = $triangle;

        return $this;
    }

    /**
     * @return bool
     */
    public function isFuel(): bool
    {
        return $this->fuel;
    }

    /**
     * @param bool $fuel
     * @return CarVerification
     */
    public function setFuel(bool $fuel): self
    {
        $this->fuel = $fuel;

        return $this;
    }

    /**
     * @return bool
     */
    public function isRoofRack(): bool
    {
        return $this->roofRack;
    }

    /**
     * @param bool $roofRack
     * @return CarVerification
     */
    public function setRoofRack(bool $roofRack): self
    {
        $this->roofRack = $roofRack;

        return $this;
    }

    /**
     * @return bool
     */
    public function isBabySeat(): bool
    {
        return $this->babySeat;
    }

    /**
     * @param bool $babySeat
     * @return CarVerification
     */
    public function setBabySeat(bool $babySeat): self
    {
        $this->babySeat = $babySeat;

        return $this;
    }

    /**
     * @return bool
     */
    public function isPrams(): bool
    {
        return $this->prams;
    }

    /**
     * @param bool $prams
     * @return CarVerification
     */
    public function setPrams(bool $prams): self
    {
        $this->prams = $prams;

        return $this;
    }

    /**
     * @return bool
     */
    public function isGps(): bool
    {
        return $this->gps;
    }

    /**
     * @param bool $gps
     * @return CarVerification
     */
    public function setGps(bool $gps): self
    {
        $this->gps = $gps;

        return $this;
    }

    /**
     * @return bool
     */
    public function isWifi(): bool
    {
        return $this->wifi;
    }

    /**
     * @param bool $wifi
     * @return CarVerification
     */
    public function setWifi(bool $wifi): self
    {
        $this->wifi = $wifi;

        return $this;
    }

    /**
     * @return bool
     */
    public function isOneWayReturn(): bool
    {
        return $this->oneWayReturn;
    }

    /**
     * @param bool $oneWayReturn
     * @return CarVerification
     */
    public function setOneWayReturn(bool $oneWayReturn): self
    {
        $this->oneWayReturn = $oneWayReturn;

        return $this;
    }

    /**
     * @return bool
     */
    public function isOddHours(): bool
    {
        return $this->oddHours;
    }

    /**
     * @param bool $oddHours
     * @return CarVerification
     */
    public function setOddHours(bool $oddHours): self
    {
        $this->oddHours = $oddHours;

        return $this;
    }

    /**
     * @return bool
     */
    public function isAdditionalDriver(): bool
    {
        return $this->additionalDriver;
    }

    /**
     * @param bool $additionalDriver
     * @return CarVerification
     */
    public function setAdditionalDriver(bool $additionalDriver): self
    {
        $this->additionalDriver = $additionalDriver;

        return $this;
    }

    /**
     * @return bool
     */
    public function isReturnToDifferentLocation(): bool
    {
        return $this->returnToDifferentLocation;
    }

    /**
     * @param bool $returnToDifferentLocation
     * @return CarVerification
     */
    public function setReturnToDifferentLocation(bool $returnToDifferentLocation): self
    {
        $this->returnToDifferentLocation = $returnToDifferentLocation;

        return $this;
    }

    /**
     * @return string
     */
    public function getRegistrationNumber(): ?string
    {
        return $this->registrationNumber;
    }

    /**
     * @param string $registrationNumber
     * @return CarVerification
     */
    public function setRegistrationNumber(string $registrationNumber): self
    {
        $this->registrationNumber = $registrationNumber;

        return $this;
    }
}
