<?php

namespace App\Entity\Partner;

use App\Entity\Booking\ManualBooking;
use App\Entity\Interfacable\TimeTraceableInterface;
use App\Entity\Traitable\TimeTraceableTrait;
use App\Repository\Partner\PartnerRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

/**
 * @ORM\Entity(repositoryClass=PartnerRepository::class)
 * @ORM\HasLifecycleCallbacks()
 */
class Partner implements TimeTraceableInterface
{

    use TimeTraceableTrait;

    /**
     * @ORM\Id
     * @ORM\GeneratedValue
     * @ORM\Column(type="integer")
     */
    private $id;

    /**
     * @ORM\Column(type="string", length=255)
     */
    private $corporateName;

    /**
     * @ORM\Column(type="string", length=255, nullable=true)
     */
    private $accountManager;

    /**
     * @ORM\Column(type="string", length=255, nullable=true)
     */
    private $address;

    /**
     * @ORM\Column(type="string", length=255, nullable=true)
     */
    private $phone;

    /**
     * @ORM\Column(type="string", length=255, nullable=true)
     */
    private $email;

    /**
     * @ORM\OneToMany(targetEntity=ManualBooking::class, mappedBy="partner")
     */
    private $manualBookings;

    public function __construct()
    {
        $this->manualBookings = new ArrayCollection();
    }

    public function __toString()
    {
        return $this->getCorporateName();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getCorporateName(): ?string
    {
        return $this->corporateName;
    }

    public function setCorporateName(string $corporateName): self
    {
        $this->corporateName = $corporateName;

        return $this;
    }

    public function getAccountManager(): ?string
    {
        return $this->accountManager;
    }

    public function setAccountManager(?string $accountManager): self
    {
        $this->accountManager = $accountManager;

        return $this;
    }

    public function getAddress(): ?string
    {
        return $this->address;
    }

    public function setAddress(?string $address): self
    {
        $this->address = $address;

        return $this;
    }

    public function getPhone(): ?string
    {
        return $this->phone;
    }

    public function setPhone(?string $phone): self
    {
        $this->phone = $phone;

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
            $manualBooking->setPartner($this);
        }

        return $this;
    }

    public function removeManualBooking(ManualBooking $manualBooking): self
    {
        if ($this->manualBookings->removeElement($manualBooking)) {
            // set the owning side to null (unless already changed)
            if ($manualBooking->getPartner() === $this) {
                $manualBooking->setPartner(null);
            }
        }

        return $this;
    }
}
