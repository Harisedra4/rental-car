<?php

namespace App\Entity\Booking;

use App\Entity\Pickup\Pickup;
use App\Entity\Returns\Returns;
use App\Entity\Driver\Driver;
use App\Entity\Payment\Payment;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

/**
 * @ORM\Entity(repositoryClass="App\Repository\Booking\BookingRepository")
 * @ORM\HasLifecycleCallbacks()
 */
class Booking
{
    /**
     * @ORM\Id()
     * @ORM\GeneratedValue()
     * @ORM\Column(type="integer")
     */
    private $id;

    /**
     * @ORM\Column(type="string", length=255)
     */
    private $reference;

    /**
     * @ORM\Column(type="datetime")
     */
    private $createdAt;

    /**
     * @ORM\Column(type="datetime")
     */
    private $updatedAt;

    /**
     * @ORM\OneToMany(targetEntity="App\Entity\Driver\Driver", mappedBy="booking", orphanRemoval=true)
     */
    private $drivers;

    /**
     * @ORM\OneToOne(targetEntity="App\Entity\Pickup\Pickup", inversedBy="booking", cascade={"persist", "remove"})
     */
    private $pickup;

    /**
     * @ORM\OneToOne(targetEntity="App\Entity\Returns\Returns", inversedBy="booking", cascade={"persist", "remove"})
     */
    private $returns;

    /**
     * @ORM\OneToOne(targetEntity="App\Entity\Payment\Payment", inversedBy="booking", cascade={"persist", "remove"})
     */
    private $payment;

    /**
     * @ORM\Column(type="string", length=255, nullable=true)
     */
    private $registrationNumber;

    /**
     * @ORM\Column(type="datetime", nullable=true)
     */
    private $pickupReminderEmailSentAt;

    /**
     * @ORM\Column(type="datetime", nullable=true)
     */
    private $pickupReminderWhatsappSentAt;

    /**
     * @ORM\Column(type="datetime", nullable=true)
     */
    private $returnReminderEmailSentAt;

    /**
     * @ORM\Column(type="datetime", nullable=true)
     */
    private $returnReminderWhatsappSentAt;

     /**
     * @ORM\Column(type="boolean", options={"default": false}, nullable=true, name="is_online_checkin")
     */
    private $isOnlineCheckin;

    public function __construct()
    {
        $this->drivers = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getReference(): ?string
    {
        return $this->reference;
    }

    public function setReference(string $reference): self
    {
        $this->reference = $reference;

        return $this;
    }

    public function getCreatedAt(): ?\DateTimeInterface
    {
        return $this->createdAt;
    }

    public function setCreatedAt(\DateTimeInterface $createdAt): self
    {
        $this->createdAt = $createdAt;

        return $this;
    }

    public function getUpdatedAt(): ?\DateTimeInterface
    {
        return $this->updatedAt;
    }

    public function setUpdatedAt(\DateTimeInterface $updatedAt): self
    {
        $this->updatedAt = $updatedAt;

        return $this;
    }

    /**
     * Gets triggered only on insert.
     *
     * @ORM\PrePersist
     */
    public function onPrePersist()
    {
        $this->createdAt = new \DateTime('now');
        $this->updatedAt = new \DateTime('now');
    }

    /**
     * Gets triggered every time on update.
     *
     * @ORM\PreUpdate
     */
    public function onPreUpdate()
    {
        $this->updatedAt = new \DateTime('now');
    }

    /**
     * @return Collection|Driver[]
     */
    public function getDrivers(): Collection
    {
        return $this->drivers;
    }

    public function addDriver(Driver $driver): self
    {
        if (!$this->drivers->contains($driver)) {
            $this->drivers[] = $driver;
            $driver->setBooking($this);
        }

        return $this;
    }

    public function removeDriver(Driver $driver): self
    {
        if ($this->drivers->contains($driver)) {
            $this->drivers->removeElement($driver);
            // set the owning side to null (unless already changed)
            if ($driver->getBooking() === $this) {
                $driver->setBooking(null);
            }
        }

        return $this;
    }

    public function getPickup(): ?Pickup
    {
        return $this->pickup;
    }

    public function setPickup(?Pickup $pickup): self
    {
        $this->pickup = $pickup;

        return $this;
    }

    public function getReturns(): ?Returns
    {
        return $this->returns;
    }

    public function setReturns(?Returns $returns): self
    {
        $this->returns = $returns;

        return $this;
    }

    public function getPayment(): ?Payment
    {
        return $this->payment;
    }

    public function setPayment(?Payment $payment): self
    {
        $this->payment = $payment;

        return $this;
    }

    public function getRegistrationNumber(): ?string
    {
        return $this->registrationNumber;
    }

    public function setRegistrationNumber(?string $registrationNumber): self
    {
        $this->registrationNumber = $registrationNumber;

        return $this;
    }

    public function getPickupReminderEmailSentAt(): ?\DateTimeInterface
    {
        return $this->pickupReminderEmailSentAt;
    }

    public function setPickupReminderEmailSentAt(?\DateTimeInterface $sentAt): self
    {
        $this->pickupReminderEmailSentAt = $sentAt;
        return $this;
    }

    public function getPickupReminderWhatsappSentAt(): ?\DateTimeInterface
    {
        return $this->pickupReminderWhatsappSentAt;
    }

    public function setPickupReminderWhatsappSentAt(?\DateTimeInterface $sentAt): self
    {
        $this->pickupReminderWhatsappSentAt = $sentAt;
        return $this;
    }

    public function getReturnReminderEmailSentAt(): ?\DateTimeInterface
    {
        return $this->returnReminderEmailSentAt;
    }

    public function setReturnReminderEmailSentAt(?\DateTimeInterface $sentAt): self
    {
        $this->returnReminderEmailSentAt = $sentAt;
        return $this;
    }

    public function getReturnReminderWhatsappSentAt(): ?\DateTimeInterface
    {
        return $this->returnReminderWhatsappSentAt;
    }

    public function setReturnReminderWhatsappSentAt(?\DateTimeInterface $sentAt): self
    {
        $this->returnReminderWhatsappSentAt = $sentAt;
        return $this;
    }
    public function isOnlineCheckin(): bool
    {
        return (bool) $this->isOnlineCheckin;
    }
    public function setIsOnlineCheckin(bool $isOnlineCheckin): self
    {
        $this->isOnlineCheckin = $isOnlineCheckin;
        return $this;
    }
}
