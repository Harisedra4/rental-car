<?php

namespace App\Entity\Booking;

use App\Constant\BookingStatus as BookingStatusConstant;
use App\Entity\Interfacable\HasLegacyRelationInterface;
use App\Entity\Interfacable\TimeTraceableInterface;
use App\Entity\Partner\Partner;
use App\Entity\Traitable\TimeTraceableTrait;
use App\Model\EntityLegacyRelationModel;
use App\Repository\Booking\ManualBookingRepository;
use App\Wp\Entity\IdriveCarRentalItems;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;

/**
 * @ORM\Entity(repositoryClass=ManualBookingRepository::class)
 * @UniqueEntity(fields={"reference"}, message="Another record with the same reference already exists")
 * @ORM\HasLifecycleCallbacks()
 */
class ManualBooking implements HasLegacyRelationInterface, TimeTraceableInterface
{
    use TimeTraceableTrait;

    // Planning status constants
    public const PLANNING_STATUS_OUT_FOR_PICKUP = 'out_for_pickup';
    public const PLANNING_STATUS_IN_FOR_RETURN = 'in_for_return';
    public const PLANNING_STATUS_DECLINE_OUT = 'decline_out';
    public const PLANNING_STATUS_DECLINE_IN = 'decline_in';
    public const PLANNING_STATUS_CANCEL_OUT = 'cancel_out';
    public const PLANNING_STATUS_CANCEL_IN = 'cancel_in';
    public const PLANNING_STATUS_COMPLETED = 'completed';
    public const PLANNING_STATUS_UPCOMING = 'upcoming';
    public const PLANNING_STATUS_CLOSED = 'closed';


    /**
     * @ORM\Id
     * @ORM\GeneratedValue
     * @ORM\Column(type="integer")
     */
    private $id;

    /**
     * @ORM\Column(type="string", length=255, unique=true)
     */
    private $reference;

    /**
     * @ORM\Column(type="datetime", nullable=true)
     */
    private $pickupDate;

    /**
     * @ORM\Column(type="datetime", nullable=true)
     */
    private $returnDate;

    /**
     * @ORM\Column(type="datetime", nullable=true)
     */
    private $bookedDate;

    /**
     * @ORM\Column(type="string", length=255, nullable=true)
     */
    private $pickupLocation;

    /**
     * @ORM\Column(type="string", length=255, nullable=true)
     */
    private $returnLocation;

    /**
     * @ORM\Column(type="string", length=255, nullable=true)
     */
    private $status;

    /**
     * @ORM\ManyToOne(targetEntity=Renter::class, inversedBy="manualBookings", cascade={"persist", "remove"})
     */
    private $renter;

    /**
     * @ORM\Column(type="string", length=255, nullable=true)
     */
    private $flight;

    /**
     * @ORM\OneToOne(targetEntity=Billing::class, inversedBy="manualBooking", cascade={"persist", "remove"})
     */
    private $billing;

    /**
     * @ORM\Column(type="string", length=255, nullable=true)
     */
    private $car;

    /**
     * @var IdriveCarRentalItems|null
     */
    private $legacyCar;

    /**
     * @ORM\OneToOne(targetEntity=BookingStatus::class, mappedBy="manualBooking", cascade={"persist", "remove"})
     */
    private $bookingStatus;

    /**
     * @ORM\Column(type="decimal", precision=10, scale=2, nullable=true)
     */
    private $supplierRatePerDay;

    /**
     * @ORM\Column(type="decimal", precision=10, scale=2, nullable=true)
     */
    private $supplierPayoutTotal;

    /**
     * @ORM\Column(type="decimal", precision=10, scale=2, nullable=true)
     */
    private $supplierPayoutNet;

    /**
     * @ORM\ManyToOne(targetEntity=Partner::class, inversedBy="manualBookings")
     */
    private $partner;

    /**
     * @ORM\Column(type="datetime", nullable=true)
     */
    private $pickupReminderSentAt;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getReference(): ?string
    {
        return $this->reference;
    }

    public function setReference(string $reference): ManualBooking
    {
        $this->reference = $reference;

        return $this;
    }

    public function getPickupDate(): ?\DateTimeInterface
    {
        return $this->pickupDate;
    }

    public function setPickupDate(?\DateTimeInterface $pickupDate): self
    {
        $this->pickupDate = $pickupDate;

        return $this;
    }

    public function getReturnDate(): ?\DateTimeInterface
    {
        return $this->returnDate;
    }

    public function setReturnDate(\DateTimeInterface $returnDate): self
    {
        $this->returnDate = $returnDate;

        return $this;
    }

    public function getBookedDate(): ?\DateTimeInterface
    {
        return $this->bookedDate;
    }

    public function setBookedDate(?\DateTimeInterface $bookedDate): self
    {
        $this->bookedDate = $bookedDate;

        return $this;
    }

    public function getPickupLocation(): ?string
    {
        return $this->pickupLocation;
    }

    public function setPickupLocation(?string $pickupLocation): self
    {
        $this->pickupLocation = $pickupLocation;

        return $this;
    }

    public function getReturnLocation(): ?string
    {
        return $this->returnLocation;
    }

    public function setReturnLocation(?string $returnLocation): self
    {
        $this->returnLocation = $returnLocation;

        return $this;
    }

    public function getStatus(): ?string
    {
        return $this->status ?? BookingStatusConstant::STATUS_PENDING;
    }

    public function setStatus(?string $status): self
    {
        $this->status = $status;
        return $this;
    }

    public function getPlanningStatus(): string
    {
        if ($this->getIsCancelled()) {
            return $this->getPickupDate() > new \DateTime() ? 
                self::PLANNING_STATUS_CANCEL_OUT : 
                self::PLANNING_STATUS_CANCEL_IN;
        }

        if ($this->getStatus() === BookingStatusConstant::STATUS_DECLINED) {
            return $this->getPickupDate() > new \DateTime() ? 
                self::PLANNING_STATUS_DECLINE_OUT : 
                self::PLANNING_STATUS_DECLINE_IN;
        }

        if ($this->getReturnDate() < new \DateTime()) {
            return self::PLANNING_STATUS_COMPLETED;
        }

        if ($this->getPickupDate() < new \DateTime() && $this->getReturnDate() > new \DateTime()) {
            return self::PLANNING_STATUS_OUT_FOR_PICKUP;
        }

        if ($this->getPickupDate() > new \DateTime()) {
            return self::PLANNING_STATUS_UPCOMING;
        }

        return self::PLANNING_STATUS_IN_FOR_RETURN;
    }

    public function getIsBlock(): ?bool
    {
        return $this->getStatus() === BookingStatusConstant::STATUS_BLOCKED;
    }

    public function getIsCancelled(): ?bool
    {
        return $this->getStatus() === BookingStatusConstant::STATUS_CANCELED;
    }

    public function getIsPending(): ?bool
    {
        return $this->getStatus() === BookingStatusConstant::STATUS_PENDING;
    }

    public function getIsAccepted(): ?bool
    {
        return $this->getStatus() === BookingStatusConstant::STATUS_ACCEPTED;
    }

    public function getIsDeclined(): ?bool
    {
        return $this->getStatus() === BookingStatusConstant::STATUS_DECLINED;
    }

    public function getRenter(): ?Renter
    {
        return $this->renter;
    }

    public function setRenter(?Renter $renter): self
    {
        $this->renter = $renter;

        return $this;
    }

    public function getFlight(): ?string
    {
        return $this->flight;
    }

    public function setFlight(?string $flight): self
    {
        $this->flight = $flight;

        return $this;
    }

    public function getBilling(): ?Billing
    {
        return $this->billing;
    }

    public function setBilling(?Billing $billing): self
    {
        $this->billing = $billing;

        return $this;
    }


    public function getFields(): array
    {
        return [
            new EntityLegacyRelationModel('legacyCar', 'car', IdriveCarRentalItems::class, 'itemId'),
        ];
    }

    public function getCar(): ?string
    {
        return $this->car;
    }

    public function setCar(?string $car): self
    {
        $this->car = $car;

        return $this;
    }

    public function getLegacyCar(): ?IdriveCarRentalItems
    {
        return $this->legacyCar;
    }

    public function setLegacyCar(?IdriveCarRentalItems $legacyCar): ManualBooking
    {
        $this->legacyCar = $legacyCar;
        return $this;
    }

    public function getBookingStatus(): ?BookingStatus
    {
        return $this->bookingStatus;
    }

    public function setBookingStatus(?BookingStatus $bookingStatus): self
    {
        // unset the owning side of the relation if necessary
        if ($bookingStatus === null && $this->bookingStatus !== null) {
            $this->bookingStatus->setManualBooking(null);
        }

        // set the owning side of the relation if necessary
        if ($bookingStatus !== null && $bookingStatus->getManualBooking() !== $this) {
            $bookingStatus->setManualBooking($this);
        }

        $this->bookingStatus = $bookingStatus;

        return $this;
    }

    public function getSupplierRatePerDay(): ?float
    {
        return $this->supplierRatePerDay;
    }

    public function setSupplierRatePerDay(?float $supplierRatePerDay): self
    {
        $this->supplierRatePerDay = $supplierRatePerDay;
        return $this;
    }

    public function getSupplierPayoutTotal(): ?float
    {
        return $this->supplierPayoutTotal;
    }

    public function setSupplierPayoutTotal(?float $supplierPayoutTotal): self
    {
        $this->supplierPayoutTotal = $supplierPayoutTotal;
        return $this;
    }

    public function getSupplierPayoutNet(): ?float
    {
        return $this->supplierPayoutNet;
    }

    public function setSupplierPayoutNet(?float $supplierPayoutNet): self
    {
        $this->supplierPayoutNet = $supplierPayoutNet;
        return $this;
    }

    public function getPartner(): ?Partner
    {
        return $this->partner;
    }

    public function setPartner(?Partner $partner): self
    {
        $this->partner = $partner;

        return $this;
    }

    public function getPickupReminderSentAt(): ?\DateTimeInterface
    {
        return $this->pickupReminderSentAt;
    }

    public function setPickupReminderSentAt(?\DateTimeInterface $pickupReminderSentAt): self
    {
        $this->pickupReminderSentAt = $pickupReminderSentAt;

        return $this;
    }

    /**
     * @ORM\Column(type="datetime", nullable=true)
     */
    private $returnReminderSentAt;

    public function getReturnReminderSentAt(): ?\DateTimeInterface
    {
        return $this->returnReminderSentAt;
    }

    public function setReturnReminderSentAt(?\DateTimeInterface $returnReminderSentAt): self
    {
        $this->returnReminderSentAt = $returnReminderSentAt;

        return $this;
    }

    /**
     * Compatibility method for legacy booking interface
     * Returns a simple object that provides getCode() method
     *
     * @return object
     */
    public function getBookingReference(): object
    {
        return new class($this->reference) {
            private $code;

            public function __construct(?string $code)
            {
                $this->code = $code ?? '';
            }

            public function getCode(): string
            {
                return $this->code;
            }
        };
    }
    public function hasExtraDriver(): bool
    {
        if (!$this->getBilling()) {
            return false;
        }

        $line = $this->getBilling()->getItemByType(BillingItemIdentifier::ADDITIONAL_DRIVER);

        return $line && $line->getQuantity() > 0;
    }

}
