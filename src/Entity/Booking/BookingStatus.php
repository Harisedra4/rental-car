<?php

namespace App\Entity\Booking;

use App\Repository\Booking\BookingStatusRepository;
use Doctrine\ORM\Mapping as ORM;

/**
 * @ORM\Entity(repositoryClass=BookingStatusRepository::class)
 */
class BookingStatus
{
    /**
     * @ORM\Id
     * @ORM\GeneratedValue
     * @ORM\Column(type="integer")
     */
    private $id;

    /**
     * @ORM\Column(type="string", length=255)
     */
    private $status;

    /**
     * @ORM\Column(type="string", length=255)
     */
    private $bookingType;

    /**
     * @ORM\Column(type="string", length=255)
     */
    private $bookingReference;

    /**
     * @ORM\OneToOne(targetEntity=ManualBooking::class, inversedBy="bookingStatus", cascade={"persist", "remove"})
     */
    private $manualBooking;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getStatus(): ?string
    {
        return $this->status;
    }

    public function setStatus(string $status): self
    {
        $this->status = $status;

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

    public function getBookingReference(): ?string
    {
        return $this->bookingReference;
    }

    public function setBookingReference(string $bookingReference): self
    {
        $this->bookingReference = $bookingReference;

        return $this;
    }

    public function getManualBooking(): ?ManualBooking
    {
        return $this->manualBooking;
    }

    public function setManualBooking(?ManualBooking $manualBooking): self
    {
        $this->manualBooking = $manualBooking;

        return $this;
    }
}
