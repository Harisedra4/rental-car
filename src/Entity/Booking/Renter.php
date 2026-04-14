<?php

namespace App\Entity\Booking;

use App\Entity\Interfacable\CommonRenterInfoInterface;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use App\Entity\Traitable\TimeTraceableTrait;
use App\Repository\Booking\RenterRepository;
use App\Entity\Interfacable\TimeTraceableInterface;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;
use function Symfony\Component\String\u;

/**
 * @ORM\Entity(repositoryClass=RenterRepository::class)
 * @ORM\HasLifecycleCallbacks()
 * @UniqueEntity(fields={"email"}, message="Another renter with the same email already exists")
 */
class Renter implements TimeTraceableInterface, CommonRenterInfoInterface
{
    use TimeTraceableTrait;

    /**
     * @ORM\Id
     * @ORM\GeneratedValue
     * @ORM\Column(type="integer")
     */
    private $id;

    /**
     * @ORM\Column(type="string", length=255, nullable=true)
     */
    private $surname;

    /**
     * @ORM\Column(type="string", length=255, nullable=true)
     */
    private $otherName;

    /**
     * @ORM\Column(type="string", length=255, nullable=true)
     */
    private $street;

    /**
     * @ORM\Column(type="string", length=255, nullable=true)
     */
    private $city;

    /**
     * @ORM\Column(type="string", length=255, nullable=true)
     */
    private $country;

    /**
     * @ORM\Column(type="string", length=255, nullable=false)
     */
    private $email;

    /**
     * @ORM\Column(type="string", length=255, nullable=true)
     */
    private $phone;

    /**
     * @ORM\OneToMany(targetEntity=ManualBooking::class, mappedBy="renter")
     */
    private $manualBookings;

    public function __construct()
    {
        $this->manualBookings = new ArrayCollection();
    }

    public function __toString()
    {
        return $this->getFullName();
    }

    public function getFullName(): string
    {
        return trim($this->getSurname() . ' ' . $this->getOtherName());
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getSurname(): ?string
    {
        return $this->surname;
    }

    public function setSurname(?string $surname): self
    {
        $this->surname = $surname;

        return $this;
    }

    public function getOtherName(): ?string
    {
        return $this->otherName;
    }

    public function setOtherName(?string $otherName): self
    {
        $this->otherName = $otherName;

        return $this;
    }

    public function getStreet(): ?string
    {
        return $this->street;
    }

    public function setStreet(?string $street): self
    {
        $this->street = $street;

        return $this;
    }

    public function getCity(): ?string
    {
        return $this->city;
    }

    public function setCity(?string $city): self
    {
        $this->city = $city;

        return $this;
    }

    public function getCountry(): ?string
    {
        return $this->country;
    }

    public function setCountry(?string $country): self
    {
        $this->country = $country;

        return $this;
    }

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function setEmail(?string $email): self
    {
        $this->email = $email;

        return $this;
    }

    public function getPhone(): ?string
    {
        return $this->phone;
    }

    public function setPhone(?string $phone): self
    {
        $this->phone = u($phone)->ensureStart('+');

        return $this;
    }

    /**
     * @return Collection<int, ManualBooking>
     */
    public function getManualBookings(): Collection
    {
        return $this->manualBookings;
    }

    public function addManualBooking(ManualBooking $manualBooking): self
    {
        if (!$this->manualBookings->contains($manualBooking)) {
            $this->manualBookings[] = $manualBooking;
            $manualBooking->setRenter($this);
        }

        return $this;
    }

    public function removeManualBooking(ManualBooking $manualBooking): self
    {
        if ($this->manualBookings->removeElement($manualBooking)) {
            // set the owning side to null (unless already changed)
            if ($manualBooking->getRenter() === $this) {
                $manualBooking->setRenter(null);
            }
        }

        return $this;
    }

    public function getFirstName(): string
    {
        return $this->getSurname() ?? '';
    }

    public function getLastName(): string
    {
        return $this->getOtherName() ?? '';
    }

    public function getEncodedId(): string
    {
        return base64_encode($this->id);
    }

    public function getAddress(): ?string
    {
        return $this->getStreet();
    }
}
