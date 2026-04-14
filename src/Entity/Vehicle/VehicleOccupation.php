<?php

namespace App\Entity\Vehicle;

use App\Entity\Booking\ManualBooking;
use App\Entity\Interfacable\HasLegacyRelationInterface;
use App\Entity\Interfacable\TimeTraceableInterface;
use App\Entity\Traitable\TimeTraceableTrait;
use App\Model\EntityLegacyRelationModel;
use App\Repository\Vehicle\VehicleOccupationRepository;
use App\Wp\Entity\IdriveCarRentalItems;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;

/**
 * @ORM\Entity(repositoryClass=VehicleOccupationRepository::class)
 * @UniqueEntity(fields={"bookingReference"}, message="Another record with the same reference already exists")
 * @ORM\HasLifecycleCallbacks()
 */
class VehicleOccupation implements TimeTraceableInterface, HasLegacyRelationInterface
{
    use TimeTraceableTrait;

    /**
     * @ORM\Id
     * @ORM\GeneratedValue
     * @ORM\Column(type="integer")
     */
    private $id;

    /**
     * @ORM\ManyToOne(targetEntity=Vehicle::class, inversedBy="vehicleOccupations", fetch="EAGER")
     * @ORM\JoinColumn(nullable=true)
     */
    private $vehicle;

    /**
     * @ORM\Column(type="string", length=255)
     */
    private $bookingReference;

    /**
     * @ORM\Column(type="string", length=255)
     */
    private $bookingType;

    /**
     * @ORM\Column(type="datetime")
     */
    private $startDate;

    /**
     * @ORM\Column(type="datetime")
     */
    private $endDate;

    /**
     * @ORM\Column(type="string", length=255, nullable=true)
     */
    private $vehType;

    /**
     * @var IdriveCarRentalItems|null
     */
    private $legacyVehType;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getVehicle(): ?Vehicle
    {
        return $this->vehicle;
    }

    public function setVehicle(?Vehicle $vehicle): self
    {
        $this->vehicle = $vehicle;

        return $this;
    }

    public function getBookingReference(): ?string
    {
        return $this->bookingReference;
    }

    public function setBookingReference(string $bookingReference): self
    {
        $this->bookingReference = $bookingReference;

        return $this;
    }

    public function getBookingType(): ?string
    {
        return $this->bookingType;
    }

    public function setBookingType(string $bookingType): self
    {
        $this->bookingType = $bookingType;

        return $this;
    }

    public function getStartDate(): ?\DateTimeInterface
    {
        return $this->startDate;
    }

    public function setStartDate(\DateTimeInterface $startDate): self
    {
        $this->startDate = $startDate;

        return $this;
    }

    public function getEndDate(): ?\DateTimeInterface
    {
        return $this->endDate;
    }

    public function setEndDate(\DateTimeInterface $endDate): self
    {
        $this->endDate = $endDate;

        return $this;
    }

    public function getVehType(): ?string
    {
        return $this->vehType;
    }

    public function setVehType(?string $vehType): self
    {
        $this->vehType = $vehType;

        return $this;
    }

    public function getFields(): array
    {
        return [
            new EntityLegacyRelationModel('legacyVehType', 'vehType', IdriveCarRentalItems::class, 'itemId'),
        ];
    }

    public function getLegacyVehType(): ?IdriveCarRentalItems
    {
        return $this->legacyVehType;
    }

    public function setLegacyVehType(?IdriveCarRentalItems $legacyVehType): self
    {
        $this->legacyVehType = $legacyVehType;

        return $this;
    }

}
