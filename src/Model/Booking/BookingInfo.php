<?php

namespace App\Model\Booking;

use App\Constant\BookingStatus;
use App\Entity\Booking\Booking;
use App\Entity\Interfacable\CommonRenterInfoInterface;
use App\Entity\JobAssignment;
use App\Entity\Partner\Partner;
use App\Entity\PaymentLink;
use App\Entity\Vehicle\Vehicle;
use App\Service\Booking\MergedBookingService;
use App\Service\Internal\UrlGeneratorAwareInterface;
use App\Service\Internal\UrlGeneratorAwareTrait;
use App\Wp\Entity\IdriveCarRentalItems;
use DateTimeInterface;

abstract class BookingInfo implements UrlGeneratorAwareInterface
{
    use UrlGeneratorAwareTrait;

    public const ACTION_TYPE_PICKUP = 'Pickup';
    public const ACTION_TYPE_RETURN = 'Return';

    public const BOOKING_TYPE_REGULAR = 'regular';
    public const BOOKING_TYPE_MANUAL = 'manual';

    private $type;

    /**
     * @var Vehicle|null
     */
    private $vehicle = null;

    /**
     * @var PaymentLink|null
     */
    private $paymentLink = null;

    /**
     * @var JobAssignment|null
     */
    private $pickupJobAssignment = null;

    /**
     * @var JobAssignment|null
     */
    private $returnJobAssignment = null;

    public function getReturnJobAssignment(): ?JobAssignment
    {
        return $this->returnJobAssignment;
    }

    public function setReturnJobAssignment(?JobAssignment $returnJobAssignment): BookingInfo
    {
        $this->returnJobAssignment = $returnJobAssignment;
        return $this;
    }

    /**
     * @var IdriveCarRentalItems|null
     */
    private $vehType;

    private $reference;
    private $renter;
    private $status;
    private $bookingStatus;
    private $actionType;
    private $flight;

    /**
     * @var Booking | null
     */
    private $commonBooking = null;

    /**
     * @var array $attachments
     */
    private $attachments;
    private $bookingDate;

    public function getType(): string
    {
        return $this->type;
    }

    public function setType(string $type): self
    {
        $this->type = $type;
        return $this;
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

    public function getVehType(): ?object
    {
        return $this->vehType;
    }

    public function setVehType(?object $vehType): self
    {
        $this->vehType = $vehType;
        return $this;
    }

    public function getReference(): string
    {
        return $this->reference;
    }

    public function setReference(string $reference): self
    {
        $this->reference = $reference;
        return $this;
    }

    /**
     * @ExcludeFromWhatsappVariableExtraction
     */
    public function getRenter(): ?CommonRenterInfoInterface
    {
        return $this->renter;
    }

    public function setRenter(?CommonRenterInfoInterface $renter): self
    {
        $this->renter = $renter;
        return $this;
    }

    abstract public function getDate(): ?DateTimeInterface;

    abstract public function getLocation(): ?string;

    public function getStatus(): string
    {
        return $this->status;
    }

    public function getBookingDate(): ?DateTimeInterface
    {
        return $this->bookingDate;
    }

    public function setBookingDate(?DateTimeInterface $bookingDate): self
    {
        $this->bookingDate = $bookingDate;
        return $this;
    }

    public function setStatus(string $status): self
    {
        $this->status = $status;
        return $this;
    }


    /**
     * @ExcludeFromWhatsappVariableExtraction
     */
    public function getStatusColor(): string
    {
        return MergedBookingService::getStatusColor($this->getStatus());
    }

    public function getBookingStatus(): ?string
    {
        return $this->bookingStatus;
    }

    public function setBookingStatus(?string $bookingStatus): self
    {
        $this->bookingStatus = $bookingStatus;
        return $this;
    }

    /**
     * @ExcludeFromWhatsappVariableExtraction
     */
    public function getBookingStatusColor(): string
    {
        return MergedBookingService::getStatusColor($this->getBookingStatusLabel());
    }


    /**
     * @ExcludeFromWhatsappVariableExtraction
     */
    abstract public function getBooking();


    abstract public function setBooking($booking);

    public function getActionType(): ?string
    {
        return $this->actionType;
    }

    public function setActionType(string $actionType): self
    {
        $this->actionType = $actionType;
        return $this;
    }


    /**
     * @ExcludeFromWhatsappVariableExtraction
     */
    public function getPickupInfo(): self
    {
        $pickupInfo = clone $this;
        $pickupInfo->setActionType(self::ACTION_TYPE_PICKUP)
            ->setStatus("Out")
            ->setBookingStatus($this->getBookingStatus() === BookingStatus::STATUS_CHECKED_IN ? BookingStatus::STATUS_CHECKED_OUT : $this->getBookingStatus())
        ;

        return $pickupInfo;
    }


    /**
     * @ExcludeFromWhatsappVariableExtraction
     */
    public function getReturnInfo(): self
    {
        $returnInfo = clone $this;
        $returnInfo->setActionType(self::ACTION_TYPE_RETURN)
            ->setStatus("In")
            ->setFlight(null)
            ->setBookingStatus($this->getBookingStatus() === BookingStatus::STATUS_CHECKED_OUT ? BookingStatus::STATUS_ACCEPTED : $this->getBookingStatus())
        ;

        return $returnInfo;
    }


    /**
     * @ExcludeFromWhatsappVariableExtraction
     */
    public function getReferenceSuffixed(): string
    {
        return $this->getReference() . '-' . $this->getActionType();
    }

    abstract public function getPickupDate(): ?DateTimeInterface;

    abstract public function getReturnDate(): ?DateTimeInterface;

    /**
     * @return string
     */
    public function getBookingStatusLabel(): string
    {
        $status = $this->getBookingStatus();
        if ($status === BookingStatus::STATUS_ACCEPTED) {
            if ($this->getActionType() === self::ACTION_TYPE_PICKUP) {
                $status = 'out';
            } else {
                $status = 'in';
            }
        } else if ($status === 'rejected') {
            $status = 'declined';
        } else if ($status === BookingStatus::STATUS_CANCELED) {
            if ($this->getActionType() === self::ACTION_TYPE_PICKUP) {
                $status = 'cancel out';
            } else {
                $status = 'cancel in';
            }
        }

        return ucfirst(strtolower(str_replace('_', ' ', $status)));
    }


    /**
     * @ExcludeFromWhatsappVariableExtraction
     */
    abstract public function getViewUrl(): ?string;


    /**
     * @ExcludeFromWhatsappVariableExtraction
     */
    abstract public function getEditUrl(): ?string;

    public function getFlight(): ?string
    {
        return $this->flight;
    }

    public function setFlight(?string $flight): self
    {
        $this->flight = $flight;
        return $this;
    }

    public function getCommonBooking(): ?Booking
    {
        return $this->commonBooking;
    }

    public function setCommonBooking(?Booking $commonBooking): BookingInfo
    {
        $this->commonBooking = $commonBooking;
        return $this;
    }

    public function getAttachments(): array
    {
        return $this->attachments ?? [];
    }

    public function setAttachments(array $attachments): BookingInfo
    {
        $this->attachments = $attachments;
        return $this;
    }

    public function isReadyForCheckIn(): bool
    {
        return $this->getCommonBooking() && $this->getCommonBooking()->getPickup() && $this->getCommonBooking()->getPickup()->getId();
    }

    public function getPaymentLink(): ?PaymentLink
    {
        return $this->paymentLink;
    }

    public function setPaymentLink(?PaymentLink $paymentLink): self
    {
        $this->paymentLink = $paymentLink;

        return $this;
    }

    public function hasPaymentLink(): bool
    {
        return $this->getPaymentLink() !== null;
    }

    public function getPickupJobAssignment(): ?JobAssignment
    {
        return $this->pickupJobAssignment;
    }

    public function setPickupJobAssignment(?JobAssignment $pickupJobAssignment): self
    {
        $this->pickupJobAssignment = $pickupJobAssignment;

        return $this;
    }

    public function getJobAssignment(): ?JobAssignment
    {
        if ($this->getActionType() === self::ACTION_TYPE_PICKUP) {
            return $this->getPickupJobAssignment();
        }else if ($this->getActionType() === self::ACTION_TYPE_RETURN) {
            return $this->getReturnJobAssignment();
        }
        return null;
    }

    public function hasExtraDriver(): bool
    {
        return false;
    }
    public function getExtra(): ?array
    {
        return null;
    }

    public function getPartner(): ?Partner
    {
        return null;
    }
}