<?php

namespace App\Entity\Driver;

use App\Entity\Booking\Booking;
use Doctrine\ORM\Mapping as ORM;

/**
 * @ORM\Entity(repositoryClass="App\Repository\Driver\DriverRepository")
 */
class Driver
{
    /**
     * @ORM\Id()
     * @ORM\GeneratedValue()
     * @ORM\Column(type="integer")
     */
    private $id;

    /**
     * @ORM\Column(type="string", length=255, nullable=true)
     */
    private $firstName;

    /**
     * @ORM\Column(type="string", length=255, nullable=true)
     */
    private $lastName;

    /**
     * @ORM\Column(type="string", length=255, nullable=true)
     */
    private $localAddress;

    /**
     * @ORM\Column(type="string", length=255, nullable=true)
     */
    private $address;

    /**
     * @ORM\Column(type="string", length=255, nullable=true)
     */
    private $city;

    /**
     * @ORM\Column(type="string", length=255, nullable=true)
     */
    private $country;

    /**
     * @ORM\Column(type="string", length=255, nullable=true)
     */
    private $phone;

    /**
     * @ORM\Column(type="string", length=255, nullable=true)
     */
    private $nicNumber;

    /**
     * @ORM\Column(type="string", length=255, nullable=true)
     */
    private $passportNumber;

    /**
     * @ORM\Column(type="string", length=255, nullable=true)
     */
    private $passportExpiryMonth;

    /**
     * @ORM\Column(type="string", length=255, nullable=true)
     */
    private $passportExpiryYear;

    /**
     * @ORM\Column(type="string", length=255, nullable=true)
     */
    private $drivingLicense;

    /**
     * @ORM\ManyToOne(targetEntity="App\Entity\Booking\Booking", inversedBy="drivers")
     * @ORM\JoinColumn(nullable=false)
     */
    private $booking;

    /**
     * @var array
     * Not mapped to database - loaded by DriverSubscriber
     */
    private $attachments = [];

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getFirstName(): string
    {
        return $this->firstName;
    }

    public function setFirstName(?string $firstName): self
    {
        $this->firstName = $firstName;

        return $this;
    }

    public function getLastName(): string
    {
        return $this->lastName;
    }

    public function setLastName(?string $lastName): self
    {
        $this->lastName = $lastName;

        return $this;
    }

    public function getLocalAddress(): ?string
    {
        return $this->localAddress;
    }

    public function setLocalAddress(?string $localAddress): self
    {
        $this->localAddress = $localAddress;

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

    public function getPhone(): ?string
    {
        return $this->phone;
    }

    public function setPhone(?string $phone): self
    {
        $this->phone = $phone;

        return $this;
    }

    public function getNicNumber(): ?string
    {
        return $this->nicNumber;
    }

    public function setNicNumber(?string $nicNumber): self
    {
        $this->nicNumber = $nicNumber;

        return $this;
    }

    public function getPassportNumber(): ?string
    {
        return $this->passportNumber;
    }

    public function setPassportNumber(?string $passportNumber): self
    {
        $this->passportNumber = $passportNumber;

        return $this;
    }

    public function getPassportExpiryMonth(): ?string
    {
        return $this->passportExpiryMonth;
    }

    public function setPassportExpiryMonth(?string $passportExpiryMonth): self
    {
        $this->passportExpiryMonth = $passportExpiryMonth;

        return $this;
    }

    public function getPassportExpiryYear(): ?string
    {
        return $this->passportExpiryYear;
    }

    public function setPassportExpiryYear(?string $passportExpiryYear): self
    {
        $this->passportExpiryYear = $passportExpiryYear;

        return $this;
    }

    public function getDrivingLicense(): ?string
    {
        return $this->drivingLicense;
    }

    public function setDrivingLicense(?string $drivingLicense): self
    {
        $this->drivingLicense = $drivingLicense;

        return $this;
    }

    public function getBooking(): ?Booking
    {
        return $this->booking;
    }

    public function setBooking(?Booking $booking): self
    {
        $this->booking = $booking;

        return $this;
    }

    public function getAttachments(): array
    {
        return $this->attachments;
    }

    public function setAttachments(array $attachments): self
    {
        $this->attachments = $attachments;

        return $this;
    }
}
