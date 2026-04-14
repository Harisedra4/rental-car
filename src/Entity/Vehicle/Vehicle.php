<?php

namespace App\Entity\Vehicle;

use App\Entity\Booking\ManualBooking;
use App\Entity\Interfacable\HasLegacyRelationInterface;
use App\Entity\Interfacable\TimeTraceableInterface;
use App\Entity\Traitable\TimeTraceableTrait;
use App\Model\EntityLegacyRelationModel;
use App\Repository\Vehicle\VehicleRepository;
use App\Wp\Entity\IdriveCarRentalItems;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

/**
 * @ORM\Entity(repositoryClass=VehicleRepository::class)
 * @ORM\HasLifecycleCallbacks()
 */
class Vehicle implements TimeTraceableInterface, HasLegacyRelationInterface
{
    use TimeTraceableTrait;

    // Vehicle status constants
    public const STATUS_FREE = 'free';
    public const STATUS_PARTIALLY_FREE = 'partially_free';
    public const STATUS_BOOKED = 'booked';
    public const STATUS_BLOCKED = 'blocked';
    public const STATUS_OUT_OF_SERVICE = 'out_of_service';
    public const INACTIVE = 'inactive';
    public const ACTIVE = 'active';

    /**
     * @ORM\Id
     * @ORM\GeneratedValue
     * @ORM\Column(type="integer")
     */
    private $id;

    /**
     * @ORM\Column(type="string", length=36, nullable=false, unique=true)
     */
    private $uuid;

    /**
     * @ORM\Column(type="string", length=255, nullable=true)
     */
    private $number;

    /**
     * @ORM\ManyToOne(targetEntity=Supplier::class, inversedBy="vehicles")
     */
    private $supplier;

    /**
     * @ORM\Column(type="string", length=255, nullable=true)
     */
    private $status;

    /**
     * @ORM\Column(type="text", nullable=true)
     */
    private $information;

    /**
     * @ORM\Column(type="string", length=255, nullable=true)
     */
    private $model;

    /**
     * @ORM\Column(type="string", length=255, nullable=true)
     */
    private $category;

    /**
     * @ORM\Column(type="date", nullable=true)
     */
    private $insuranceRenewalDate;

    /**
     * @ORM\Column(type="date", nullable=true)
     */
    private $roadTaxRenewal;

    /**
     * @ORM\Column(type="date", nullable=true)
     */
    private $fitnessTestDate;

    /**
     * @var IdriveCarRentalItems|null
     */
    private $legacyModel = null;

    /**
     * @ORM\Column(type="date", nullable=true)
     */
    private $psvlRenewal;

    /**
     * @ORM\OneToMany(targetEntity=VehicleOccupation::class, mappedBy="vehicle", orphanRemoval=true)
     */
    private $vehicleOccupations;

    /**
     * @ORM\OneToMany(targetEntity=VehicleBlockingPeriod::class, mappedBy="vehicle", orphanRemoval=true, cascade={"persist", "remove"})
     */
    private $blockingPeriods;

    /**
     * @ORM\ManyToOne(targetEntity=BusinessLead::class, inversedBy="vehicles")
     */
    private $businessLead;

    public function __construct()
    {
        $this->vehicleOccupations = new ArrayCollection();
        $this->blockingPeriods = new ArrayCollection();
    }

    public function __toString()
    {
        return $this->getNumber() . ' - ' . $this->getLegacyModel();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNumber(): ?string
    {
        return $this->number;
    }

    public function setNumber(?string $number): self
    {
        $this->number = $number;

        return $this;
    }

    public function getSupplier(): ?Supplier
    {
        return $this->supplier;
    }

    public function setSupplier(?Supplier $supplier): self
    {
        $this->supplier = $supplier;

        return $this;
    }

    public function getStatusClass(): string
    {
        switch ($this->getStatus()) {
            case self::STATUS_FREE:
                return 'success';
            case self::STATUS_PARTIALLY_FREE:
                return 'info';
            case self::STATUS_BOOKED:
                return 'warning';
            case self::STATUS_OUT_OF_SERVICE:
                return 'danger';
            default:
                return 'default';
        }
    }

    public function getStatus(): ?string
    {
        if ($this->status === self::STATUS_OUT_OF_SERVICE || $this->status === self::INACTIVE) {
            return self::STATUS_OUT_OF_SERVICE;
        }

        $now = new \DateTime();
        $hasActiveBooking = false;
        $hasGap = false;
        $lastReturnDate = null;

        // Check vehicle occupations
        foreach ($this->getVehicleOccupations() as $occupation) {
            if ($occupation->getStartDate() <= $now && $occupation->getEndDate() >= $now) {
                $hasActiveBooking = true;
                break;
            }

            if ($lastReturnDate !== null) {
                $gap = $occupation->getStartDate()->diff($lastReturnDate);
                if ($gap->days >= 1) {
                    $hasGap = true;
                }
            }
            $lastReturnDate = $occupation->getEndDate();
        }

        if ($hasActiveBooking) {
            return self::STATUS_BOOKED;
        } elseif ($hasGap) {
            return self::STATUS_PARTIALLY_FREE;
        } else {
            return self::STATUS_FREE;
        }
    }

    public function getStatusLabel(): string
    {
        switch ($this->getStatus()) {
            case self::STATUS_FREE:
                return 'Free';
            case self::STATUS_PARTIALLY_FREE:
                return 'Partially Free';
            case self::STATUS_BOOKED:
                return 'Booked';
            case self::STATUS_OUT_OF_SERVICE:
                return 'Out of Service';
            default:
                return 'Unknown';
        }
    }

    public function getInformation(): ?string
    {
        return $this->information;
    }

    public function setInformation(?string $information): self
    {
        $this->information = $information;

        return $this;
    }

    public function getModel(): ?string
    {
        return $this->model;
    }

    public function setModel(?string $model): self
    {
        $this->model = $model;

        return $this;
    }

    public function getCategory(): ?string
    {
        return $this->category;
    }

    public function setCategory(?string $category): self
    {
        $this->category = $category;

        return $this;
    }

    public function getFuelType(): ?string
    {
        return $this->fuelType;
    }

    public function setFuelType(?string $fuelType): self
    {
        $this->fuelType = $fuelType;

        return $this;
    }

    public function getFeatures(): ?string
    {
        return $this->features;
    }

    public function setFeatures(?string $features): self
    {
        $this->features = $features;

        return $this;
    }

    public function getTransmissionType(): ?string
    {
        return $this->transmissionType;
    }

    public function setTransmissionType(?string $transmissionType): self
    {
        $this->transmissionType = $transmissionType;

        return $this;
    }

    public function getInsuranceRenewalDate(): ?\DateTimeInterface
    {
        return $this->insuranceRenewalDate;
    }

    public function setInsuranceRenewalDate(?\DateTimeInterface $insuranceRenewalDate): self
    {
        $this->insuranceRenewalDate = $insuranceRenewalDate;

        return $this;
    }

    public function getRoadTaxRenewal(): ?\DateTimeInterface
    {
        return $this->roadTaxRenewal;
    }

    public function setRoadTaxRenewal(?\DateTimeInterface $roadTaxRenewal): self
    {
        $this->roadTaxRenewal = $roadTaxRenewal;

        return $this;
    }

    public function getFitnessTestDate(): ?\DateTimeInterface
    {
        return $this->fitnessTestDate;
    }

    public function setFitnessTestDate(?\DateTimeInterface $fitnessTestDate): self
    {
        $this->fitnessTestDate = $fitnessTestDate;

        return $this;
    }

    /**
     * @return mixed
     */
    public function getUuid()
    {
        return $this->uuid;
    }

    /**
     * @param mixed $uuid
     */
    public function setUuid($uuid): Vehicle
    {
        $this->uuid = $uuid;

        return $this;
    }

    public function getFields(): array
    {
        return [
            new EntityLegacyRelationModel('legacyModel', 'model', IdriveCarRentalItems::class, 'itemId'),
        ];
    }

    public function getLegacyModel(): ?IdriveCarRentalItems
    {
        return $this->legacyModel;
    }

    public function setLegacyModel(?IdriveCarRentalItems $legacyModel): Vehicle
    {
        $this->legacyModel = $legacyModel;

        return $this;
    }

    public function getNextStatus(): string
    {
        switch ($this->status) {
            case 'ACTIVE':
                return 'INACTIVE';
            case 'INACTIVE':
                return 'ACTIVE';
            default:
                return 'DEFAULT';
        }
    }

    public function getPsvlRenewal(): ?\DateTimeInterface
    {
        return $this->psvlRenewal;
    }

    public function setPsvlRenewal(?\DateTimeInterface $psvlRenewal): self
    {
        $this->psvlRenewal = $psvlRenewal;

        return $this;
    }

    public function setStatus(?string $status): self
    {
        $this->status = $status;

        return $this;
    }

    /**
     * @return Collection<int, VehicleOccupation>
     */
    public function getVehicleOccupations(): Collection
    {
        return $this->vehicleOccupations;
    }

    public function addVehicleOccupation(VehicleOccupation $vehicleOccupation): self
    {
        if (!$this->vehicleOccupations->contains($vehicleOccupation)) {
            $this->vehicleOccupations[] = $vehicleOccupation;
            $vehicleOccupation->setVehicle($this);
        }

        return $this;
    }

    public function removeVehicleOccupation(VehicleOccupation $vehicleOccupation): self
    {
        if ($this->vehicleOccupations->removeElement($vehicleOccupation)) {
            // set the owning side to null (unless already changed)
            if ($vehicleOccupation->getVehicle() === $this) {
                $vehicleOccupation->setVehicle(null);
            }
        }

        return $this;
    }

    public function getBusinessLead(): ?BusinessLead
    {
        return $this->businessLead;
    }

    public function setBusinessLead(?BusinessLead $businessLead): self
    {
        $this->businessLead = $businessLead;

        return $this;
    }

    /**
     * @return Collection<int, VehicleBlockingPeriod>
     */
    public function getBlockingPeriods(): Collection
    {
        return $this->blockingPeriods;
    }

    public function addBlockingPeriod(VehicleBlockingPeriod $blockingPeriod): self
    {
        if (!$this->blockingPeriods->contains($blockingPeriod)) {
            $this->blockingPeriods[] = $blockingPeriod;
            $blockingPeriod->setVehicle($this);
        }

        return $this;
    }

    public function removeBlockingPeriod(VehicleBlockingPeriod $blockingPeriod): self
    {
        if ($this->blockingPeriods->removeElement($blockingPeriod)) {
            // set the owning side to null (unless already changed)
            if ($blockingPeriod->getVehicle() === $this) {
                $blockingPeriod->setVehicle(null);
            }
        }

        return $this;
    }

    public function isCurrentlyBlocked(): bool
    {
        $now = new \DateTime();
        foreach ($this->blockingPeriods as $blockingPeriod) {
            if ($blockingPeriod->isCurrentlyBlocked()) {
                return true;
            }
        }
        return false;
    }

    public function getCurrentStatus(): string
    {
        if ($this->isCurrentlyBlocked()) {
            return self::STATUS_BLOCKED;
        }

        return $this->getStatus() ?? self::STATUS_FREE;
    }

    public function getCurrentStatusLabel(): string
    {
        switch ($this->getCurrentStatus()) {
            case self::STATUS_FREE:
                return 'Free';
            case self::STATUS_PARTIALLY_FREE:
                return 'Partially Free';
            case self::STATUS_BOOKED:
                return 'Booked';
            case self::STATUS_OUT_OF_SERVICE:
                return 'Out of Service';
            case self::STATUS_BLOCKED:
                return 'Blocked';
            default:
                return 'Unknown';
        }
    }

    public function getCurrentStatusClass(): string
    {
        switch ($this->getCurrentStatus()) {
            case self::STATUS_FREE:
                return 'success';
            case self::STATUS_PARTIALLY_FREE:
                return 'info';
            case self::STATUS_BOOKED:
                return 'warning';
            case self::STATUS_OUT_OF_SERVICE:
            case self::STATUS_BLOCKED:
                return 'danger';
            default:
                return 'default';
        }
    }
}
