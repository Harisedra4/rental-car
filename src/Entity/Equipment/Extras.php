<?php

namespace App\Entity\Equipment;

use App\Repository\Equipment\ExtrasRepository;
use Doctrine\ORM\Mapping as ORM;

/**
 * @ORM\Entity(repositoryClass=ExtrasRepository::class)
 */
class Extras
{
    /**
     * @ORM\Id
     * @ORM\GeneratedValue
     * @ORM\Column(type="integer")
     */
    private $id;

    /**
     * @ORM\Column(type="boolean", nullable=true)
     */
    private $babySeat;

    /**
     * @ORM\Column(type="boolean", nullable=true)
     */
    private $gps;

    /**
     * @ORM\Column(type="boolean", nullable=true)
     */
    private $wifi;

    /**
     * @ORM\Column(type="boolean", nullable=true)
     */
    private $oneWayReturn;

    /**
     * @ORM\Column(type="boolean", nullable=true)
     */
    private $rackroof;

    /**
     * @ORM\Column(type="boolean", nullable=true)
     */
    private $oddHours;

    /**
     * @ORM\Column(type="boolean", nullable=true)
     */
    private $boosterSeat;

    /**
     * @ORM\Column(type="boolean", nullable=true)
     */
    private $pram;

    /**
     * @ORM\Column(type="boolean", nullable=true)
     */
    private $addDriver;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getBabySeat(): ?bool
    {
        return $this->babySeat;
    }

    public function setBabySeat(?bool $babySeat): self
    {
        $this->babySeat = $babySeat;

        return $this;
    }

    public function getGps(): ?bool
    {
        return $this->gps;
    }

    public function setGps(?bool $gps): self
    {
        $this->gps = $gps;

        return $this;
    }

    public function getWifi(): ?bool
    {
        return $this->wifi;
    }

    public function setWifi(?bool $wifi): self
    {
        $this->wifi = $wifi;

        return $this;
    }

    public function getOneWayReturn(): ?bool
    {
        return $this->oneWayReturn;
    }

    public function setOneWayReturn(?bool $oneWayReturn): self
    {
        $this->oneWayReturn = $oneWayReturn;

        return $this;
    }

    public function getRackroof(): ?bool
    {
        return $this->rackroof;
    }

    public function setRackroof(?bool $rackroof): self
    {
        $this->rackroof = $rackroof;

        return $this;
    }

    public function getOddHours(): ?bool
    {
        return $this->oddHours;
    }

    public function setOddHours(?bool $oddHours): self
    {
        $this->oddHours = $oddHours;

        return $this;
    }

    public function getBoosterSeat(): ?bool
    {
        return $this->boosterSeat;
    }

    public function setBoosterSeat(?bool $boosterSeat): self
    {
        $this->boosterSeat = $boosterSeat;

        return $this;
    }

    public function getPram(): ?bool
    {
        return $this->pram;
    }

    public function setPram(?bool $pram): self
    {
        $this->pram = $pram;

        return $this;
    }

    public function getAddDriver(): ?bool
    {
        return $this->addDriver;
    }

    public function setAddDriver(?bool $addDriver): self
    {
        $this->addDriver = $addDriver;

        return $this;
    }

    public function asArray(): array
    {
        return [
            ['title' => 'Baby Seat', 'value' => $this->getBabySeat()],
            ['title' => 'GPS', 'value' => $this->getGps()],
            ['title' => 'WiFi', 'value' => $this->getWifi()],
            ['title' => 'One Way Return', 'value' => $this->getOneWayReturn()],
            ['title' => 'Rack Roof', 'value' => $this->getRackroof()],
            ['title' => 'Odd Hours', 'value' => $this->getOddHours()],
            ['title' => 'Booster Seat', 'value' => $this->getBoosterSeat()],
            ['title' => 'Pram', 'value' => $this->getPram()],
            ['title' => 'Additional Driver', 'value' => $this->getAddDriver()],
        ];
    }
}
