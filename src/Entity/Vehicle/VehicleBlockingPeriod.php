<?php

namespace App\Entity\Vehicle;

use App\Entity\Interfacable\TimeTraceableInterface;
use App\Entity\Traitable\TimeTraceableTrait;
use App\Repository\Vehicle\VehicleBlockingPeriodRepository;
use App\Validator\Constraints\DateRange;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;
use App\Validator\Constraints\VehicleAvailability;

/**
 * @ORM\Entity(repositoryClass=VehicleBlockingPeriodRepository::class)
 * @ORM\HasLifecycleCallbacks()
 * @DateRange(
 *     startField="startDate",
 *     endField="endDate",
 *     strict=true,
 *     message="La date de fin doit être postérieure à la date de début."
 * )
 * @VehicleAvailability()
 */
class VehicleBlockingPeriod implements TimeTraceableInterface
{
    use TimeTraceableTrait;

    /**
     * @ORM\Id
     * @ORM\GeneratedValue
     * @ORM\Column(type="integer")
     */
    private $id;

    /**
     * @ORM\ManyToOne(targetEntity=Vehicle::class, inversedBy="blockingPeriods")
     * @ORM\JoinColumn(nullable=false)
     */
    private $vehicle;

    /**
     * @ORM\Column(type="datetime")
     * @Assert\NotNull(message="La date de début est obligatoire")
     */
    private $startDate;

    /**
     * @ORM\Column(type="datetime")
     * @Assert\NotNull(message="La date de fin est obligatoire")
     */
    private $endDate;

    /**
     * @ORM\Column(type="text", nullable=true)
     */
    private $description;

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

    public function isCurrentlyBlocked(): bool
    {
        $now = new \DateTime();
        return $this->startDate <= $now && $this->endDate >= $now;
    }

    public function __toString(): string
    {
        return sprintf(
            'Blocage du %s au %s',
            $this->startDate->format('d/m/Y'),
            $this->endDate->format('d/m/Y')
        );
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(?string $description): self
    {
        $this->description = $description;

        return $this;
    }
} 