<?php

namespace App\Entity\Equipment;

use App\Entity\Pickup\Pickup;
use App\Entity\Returns\Returns;
use Doctrine\ORM\Mapping as ORM;

/**
 * @ORM\Entity(repositoryClass="App\Repository\Equipment\EquipmentRepository")
 */
class Equipment
{
    /**
     * @ORM\Id()
     * @ORM\GeneratedValue()
     * @ORM\Column(type="integer")
     */
    private $id;

    /**
     * @ORM\Column(type="boolean")
     */
    private $spareWheel;

    /**
     * @ORM\Column(type="boolean")
     */
    private $liftingJack;

    /**
     * @ORM\Column(type="boolean")
     */
    private $toolKit;

    /**
     * @ORM\Column(type="boolean")
     */
    private $aerial;

    /**
     * @ORM\Column(type="boolean")
     */
    private $fireExtinguisher;

    /**
     * @ORM\Column(type="boolean")
     */
    private $cigaretteLighter;

    /**
     * @ORM\Column(type="boolean")
     */
    private $wheelDisk;

    /**
     * @ORM\Column(type="boolean")
     */
    private $triangle;

    /**
     * @ORM\Column(type="boolean")
     */
    private $fuel;

    /**
     * @ORM\OneToOne(targetEntity="App\Entity\Pickup\Pickup", mappedBy="equipment", cascade={"persist", "remove"})
     */
    private $pickup;

    /**
     * @ORM\OneToOne(targetEntity="App\Entity\Returns\Returns", mappedBy="equipment", cascade={"persist", "remove"})
     */
    private $returns;

    public function asArray(): array
    {
        return [
            ['title' => 'Spare Wheel', 'value' => $this->getSpareWheel() ],
            ['title' => 'Lifting Jack', 'value' => $this->getLiftingJack() ],
            ['title' => 'Toolkit', 'value' => $this->getToolKit() ],
            ['title' => 'Aerial', 'value' => $this->getAerial() ],
            ['title' => 'Fire Extinguisher', 'value' => $this->getFireExtinguisher() ],
            ['title' => 'Cigarette Lighter', 'value' => $this->getCigaretteLighter() ],
            ['title' => 'Wheel Disk', 'value' => $this->getWheelDisk() ],
            ['title' => 'Triangle', 'value' => $this->getTriangle() ],
            ['title' => 'Fuel', 'value' => $this->getFuel() ],
        ];
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getSpareWheel(): ?bool
    {
        return $this->spareWheel;
    }

    public function setSpareWheel(bool $spareWheel): self
    {
        $this->spareWheel = $spareWheel;

        return $this;
    }

    public function getLiftingJack(): ?bool
    {
        return $this->liftingJack;
    }

    public function setLiftingJack(bool $liftingJack): self
    {
        $this->liftingJack = $liftingJack;

        return $this;
    }

    public function getToolKit(): ?bool
    {
        return $this->toolKit;
    }

    public function setToolKit(bool $toolKit): self
    {
        $this->toolKit = $toolKit;

        return $this;
    }

    public function getAerial(): ?bool
    {
        return $this->aerial;
    }

    public function setAerial(bool $aerial): self
    {
        $this->aerial = $aerial;

        return $this;
    }

    public function getFireExtinguisher(): ?bool
    {
        return $this->fireExtinguisher;
    }

    public function setFireExtinguisher(bool $fireExtinguisher): self
    {
        $this->fireExtinguisher = $fireExtinguisher;

        return $this;
    }

    public function getCigaretteLighter(): ?bool
    {
        return $this->cigaretteLighter;
    }

    public function setCigaretteLighter(bool $cigaretteLighter): self
    {
        $this->cigaretteLighter = $cigaretteLighter;

        return $this;
    }

    public function getWheelDisk(): ?bool
    {
        return $this->wheelDisk;
    }

    public function setWheelDisk(bool $wheelDisk): self
    {
        $this->wheelDisk = $wheelDisk;

        return $this;
    }

    public function getTriangle(): ?bool
    {
        return $this->triangle;
    }

    public function setTriangle(bool $triangle): self
    {
        $this->triangle = $triangle;

        return $this;
    }

    public function getFuel(): ?bool
    {
        return $this->fuel;
    }

    public function setFuel(bool $fuel): self
    {
        $this->fuel = $fuel;

        return $this;
    }


    public function getPickup(): ?Pickup
    {
        return $this->pickup;
    }

    public function setPickup(?Pickup $pickup): self
    {
        $this->pickup = $pickup;

        // set (or unset) the owning side of the relation if necessary
        $newEquipment = $pickup === null ? null : $this;
        if ($newEquipment !== $pickup->getEquipment()) {
            $pickup->setEquipment($newEquipment);
        }

        return $this;
    }
    public function getReturns(): ?Returns
    {
        return $this->returns;
    }

    public function setReturns(?Returns $returns): self
    {
        $this->returns = $returns;

        // set (or unset) the owning side of the relation if necessary
        $newEquipment = $returns === null ? null : $this;
        if ($newEquipment !== $returns->getEquipment()) {
            $returns->setEquipment($newEquipment);
        }

        return $this;
    }
}
