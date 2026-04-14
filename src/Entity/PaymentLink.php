<?php

namespace App\Entity;

use App\Entity\Interfacable\TimeTraceableInterface;
use App\Entity\Traitable\TimeTraceableTrait;
use App\Model\Booking\BookingInfo;
use App\Repository\PaymentLinkRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

/**
 * @ORM\Entity(repositoryClass=PaymentLinkRepository::class)
 * @ORM\HasLifecycleCallbacks()
 */
class PaymentLink implements TimeTraceableInterface, UuidableInterface
{
    use TimeTraceableTrait;

    /**
     * @ORM\Id
     * @ORM\GeneratedValue
     * @ORM\Column(type="integer")
     */
    private $id;

    /**
     * @ORM\Column(type="string", length=255, unique=true)
     */
    private $uuid;

    /**
     * @ORM\Column(type="string", length=255)
     */
    private $bookingRef;

    /**
     * @ORM\Column(type="string", length=255, nullable=true)
     * @Assert\Url()
     */
    private $rentalPaymentLink;

    /**
     * @ORM\Column(type="string", length=255, nullable=true)
     * @Assert\Url()
     */
    private $servicePaymentLink;

    /**
     * @ORM\Column(type="string", length=255, nullable=true)
     * @Assert\Url()
     */
    private $insurancePaymentLink;

    /**
     * @ORM\Column(type="string", length=255, nullable=true)
     * @Assert\Url()
     */
    private $mobipaidPaymentLink;

    /**
     * @ORM\Column(type="string", length=255, nullable=true)
     * @Assert\Url()
     */

    private $mobipaidInsurancePreAthLink;

    /**
     * @ORM\Column(type="boolean")
     */
    private $isActive = true;

    /**
     * @ORM\Column(type="string", length=255, unique=true, nullable=true)
     */
    private $invoiceNumber;

    /**
     * @ORM\Column(type="decimal", precision=10, scale=2, nullable=true)
     */
    private $mobipaidPaymentAmount;

     /**
     * @ORM\Column(type="decimal", precision=10, scale=2, nullable=true)
     */
    private $mobipaidPreAuthAmount;

    /**
     * @var BookingInfo
     */
    private $booking;

    private $insuranceAmount;
    private $rentalAmount;
    private $serviceAmount;


    public function getId(): ?int
    {
        return $this->id;
    }

    public function getUuid(): ?string
    {
        return $this->uuid;
    }

    public function setUuid(?string $uuid): self
    {
        $this->uuid = $uuid;

        return $this;
    }

    public function getBookingRef(): ?string
    {
        return $this->bookingRef;
    }

    public function setBookingRef(string $bookingRef): self
    {
        $this->bookingRef = $bookingRef;

        return $this;
    }

    public function getRentalPaymentLink(): ?string
    {
        return $this->rentalPaymentLink;
    }

    public function setRentalPaymentLink(?string $rentalPaymentLink): self
    {
        $this->rentalPaymentLink = $rentalPaymentLink;

        return $this;
    }

    public function getServicePaymentLink(): ?string
    {
        return $this->servicePaymentLink;
    }

    public function setServicePaymentLink(?string $servicePaymentLink): self
    {
        $this->servicePaymentLink = $servicePaymentLink;

        return $this;
    }

    public function getInsurancePaymentLink(): ?string
    {
        return $this->insurancePaymentLink;
    }

    public function setInsurancePaymentLink(?string $insurancePaymentLink): self
    {
        $this->insurancePaymentLink = $insurancePaymentLink;

        return $this;
    }
    public function getMobipaidPaymentLink(): ?string
    {
        return $this->mobipaidPaymentLink;
    }
    public function setMobipaidPaymentLink(?string $mobipaidPaymentLink): self
    {
        $this->mobipaidPaymentLink = $mobipaidPaymentLink;
        return $this;
    }
    public function getMobipaidInsurancePreAthLink(): ?string
    {
        return $this->mobipaidInsurancePreAthLink;
    }
    public function setMobipaidInsurancePreAthLink(?string $mobipaidInsurancePreAthLink): self
    {
        $this->mobipaidInsurancePreAthLink = $mobipaidInsurancePreAthLink;
        return $this;
    }

    public function isActive(): ?bool
    {
        return $this->isActive;
    }

    public function setIsActive(bool $isActive): self
    {
        $this->isActive = $isActive;

        return $this;
    }

    public function getInvoiceNumber(): ?string
    {
        return $this->invoiceNumber;
    }

    public function setInvoiceNumber(?string $invoiceNumber): self
    {
        $this->invoiceNumber = $invoiceNumber;

        return $this;
    }

    public function setBooking(BookingInfo $booking): self
    {
        $this->booking = $booking;
        return $this;
    }

    public function getBooking(): ?BookingInfo
    {
        return $this->booking;
    }

    /**
     * @return mixed
     */
    public function getInsuranceAmount()
    {
        return $this->insuranceAmount;
    }

    /**
     * @param mixed $insuranceAmount
     * @return PaymentLink
     */
    public function setInsuranceAmount($insuranceAmount): PaymentLink
    {
        $this->insuranceAmount = $insuranceAmount;
        return $this;
    }


    /**
     * @return mixed
     */
    public function getRentalAmount()
    {
        return $this->rentalAmount;
    }

    /**
     * @param mixed $rentalAmount
     * @return PaymentLink
     */
    public function setRentalAmount($rentalAmount): PaymentLink
    {
        $this->rentalAmount = $rentalAmount;
        return $this;
    }

    /**
     * @return mixed
     */
    public function getServiceAmount()
    {
        return $this->serviceAmount;
    }

    /**
     * @param mixed $serviceAmount
     * @return PaymentLink
     */
    public function setServiceAmount($serviceAmount): PaymentLink
    {
        $this->serviceAmount = $serviceAmount;
        return $this;
    }
    public function getMobipaidPaymentAmount(): ?float
    {
        return $this->mobipaidPaymentAmount;
    }
    public function setMobipaidPaymentAmount(?float $mobipaidPaymentAmount): self
    {
        $this->mobipaidPaymentAmount = $mobipaidPaymentAmount;
        return $this;
    }
    public function getMobipaidPreAuthAmount(): ?float
    {
        return $this->mobipaidPreAuthAmount;
    }
    public function setMobipaidPreAuthAmount(?float $mobipaidPreAuthAmount): self
    {
        $this->mobipaidPreAuthAmount = $mobipaidPreAuthAmount;
        return $this;
    }
}
