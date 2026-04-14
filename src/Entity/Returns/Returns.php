<?php

namespace App\Entity\Returns;

use App\Entity\Booking\Booking;
use App\Entity\Equipment\Equipment;
use App\Entity\Equipment\Extras;
use App\Entity\User\User;
use Doctrine\ORM\Mapping as ORM;

/**
 * @ORM\Entity(repositoryClass="App\Repository\Returns\ReturnsRepository")
 * @ORM\HasLifecycleCallbacks()
 */
class Returns
{
    /**
     * @ORM\Id()
     * @ORM\GeneratedValue()
     * @ORM\Column(type="integer")
     */
    private $id;

    /**
     * @ORM\Column(type="integer")
     */
    private $odometer;

    /**
     * @ORM\Column(type="text", nullable=true)
     */
    private $comment;

    /**
     * @ORM\Column(type="datetime")
     */
    private $createdAt;

    /**
     * @ORM\Column(type="datetime")
     */
    private $updatedAt;

    /**
     * @ORM\Column(type="string", length=255, nullable=true)
     */
    private $picturesFileName;

    /**
     * @ORM\Column(type="text", nullable=true)
     */
    private $signature;

    /**
     * @ORM\OneToOne(targetEntity="App\Entity\Equipment\Equipment", cascade={"persist", "remove"})
     * @ORM\JoinColumn(nullable=false)
     */
    private $equipment;

    /**
     * @ORM\OneToOne(targetEntity="App\Entity\Equipment\Extras", cascade={"persist", "remove"})
     * @ORM\JoinColumn(nullable=true)
     */
    private $extras;

    /**
     * @ORM\ManyToOne(targetEntity="App\Entity\User\User")
     * @ORM\JoinColumn(nullable=false)
     */
    private $collectedBy;

    /**
     * @ORM\OneToOne(targetEntity="App\Entity\Booking\Booking", mappedBy="returns", cascade={"persist", "remove"})
     */
    private $booking;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getOdometer(): ?int
    {
        return $this->odometer;
    }

    public function setOdometer(int $odometer): self
    {
        $this->odometer = $odometer;

        return $this;
    }

    public function getComment(): ?string
    {
        return $this->comment ?? '';
    }

    public function setComment(?string $comment): self
    {
        $this->comment = $comment;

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

    public function getPicturesFileName(): ?string
    {
        return $this->picturesFileName;
    }

    public function setPicturesFileName(?string $picturesFileName): self
    {
        $this->picturesFileName = $picturesFileName;

        return $this;
    }

    public function getSignature(): ?string
    {
        return $this->signature;
    }

    public function setSignature(?string $signature): self
    {
        $this->signature = $signature;

        return $this;
    }

    public function getEquipment(): ?Equipment
    {
        return $this->equipment;
    }

    public function setEquipment(Equipment $equipment): self
    {
        $this->equipment = $equipment;
        $equipment->setReturns($this);
        return $this;
    }

    public function getExtras(): ?Extras
    {
        return $this->extras;
    }

    public function setExtras(?Extras $extras): self
    {
        $this->extras = $extras;

        return $this;
    }

    public function getCollectedBy(): ?User
    {
        return $this->collectedBy;
    }

    public function setCollectedBy(?User $collectedBy): self
    {
        $this->collectedBy = $collectedBy;

        return $this;
    }

    public function getBooking(): ?Booking
    {
        return $this->booking;
    }

    public function setBooking(?Booking $booking): self
    {
        $this->booking = $booking;

        // set (or unset) the owning side of the relation if necessary
        $newReturns = $booking === null ? null : $this;
        if ($newReturns !== $booking->getReturns()) {
            $booking->setReturns($newReturns);
        }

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
}
