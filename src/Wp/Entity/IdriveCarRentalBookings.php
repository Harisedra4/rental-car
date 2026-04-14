<?php

namespace App\Wp\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * IdriveCarRentalBookings
 *
 * @ORM\Table(name="idrive_car_rental_bookings", uniqueConstraints={@ORM\UniqueConstraint(name="booking_code", columns={"booking_code"})}, indexes={@ORM\Index(name="blog_id", columns={"blog_id"}), @ORM\Index(name="booking_timestamp", columns={"booking_timestamp"}), @ORM\Index(name="coupon_code", columns={"coupon_code"}), @ORM\Index(name="customer_id", columns={"customer_id"}), @ORM\Index(name="is_cancelled", columns={"is_cancelled"}), @ORM\Index(name="is_completed_early", columns={"is_completed_early"}), @ORM\Index(name="last_edit_timestamp", columns={"last_edit_timestamp"}), @ORM\Index(name="pickup_location_code", columns={"pickup_location_code"}), @ORM\Index(name="pickup_timestamp", columns={"pickup_timestamp"}), @ORM\Index(name="return_location_code", columns={"return_location_code"}), @ORM\Index(name="return_timestamp", columns={"return_timestamp"})})
 * @ORM\Entity
 */
class IdriveCarRentalBookings
{
    /**
     * @var int
     *
     * @ORM\Column(name="booking_id", type="integer", nullable=false, options={"unsigned"=true})
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="IDENTITY")
     */
    private $bookingId;

    /**
     * @var string|null
     *
     * @ORM\Column(name="booking_code", type="string", length=25, nullable=true)
     */
    private $bookingCode;

    /**
     * @var string
     *
     * @ORM\Column(name="coupon_code", type="string", length=50, nullable=false)
     */
    private $couponCode;

    /**
     * @var int
     *
     * @ORM\Column(name="booking_timestamp", type="integer", nullable=false, options={"unsigned"=true})
     */
    private $bookingTimestamp = '0';

    /**
     * @var int
     *
     * @ORM\Column(name="last_edit_timestamp", type="integer", nullable=false, options={"unsigned"=true})
     */
    private $lastEditTimestamp = '0';

    /**
     * @var int
     *
     * @ORM\Column(name="pickup_timestamp", type="integer", nullable=false, options={"unsigned"=true})
     */
    private $pickupTimestamp = '0';

    /**
     * @var int
     *
     * @ORM\Column(name="return_timestamp", type="integer", nullable=false, options={"unsigned"=true})
     */
    private $returnTimestamp = '0';

    /**
     * @var string
     *
     * @ORM\Column(name="pickup_location_code", type="string", length=50, nullable=false)
     */
    private $pickupLocationCode;

    /**
     * @var string
     *
     * @ORM\Column(name="return_location_code", type="string", length=50, nullable=false)
     */
    private $returnLocationCode;

    /**
     * @var int
     *
     * @ORM\Column(name="partner_id", type="integer", nullable=false, options={"default"="-1"})
     */
    private $partnerId = -1;

    /**
     * @var int
     *
     * @ORM\Column(name="manufacturer_id", type="integer", nullable=false, options={"default"="-1"})
     */
    private $manufacturerId = -1;

    /**
     * @var int
     *
     * @ORM\Column(name="body_type_id", type="integer", nullable=false, options={"default"="-1"})
     */
    private $bodyTypeId = -1;

    /**
     * @var int
     *
     * @ORM\Column(name="transmission_type_id", type="integer", nullable=false, options={"default"="-1"})
     */
    private $transmissionTypeId = -1;

    /**
     * @var int
     *
     * @ORM\Column(name="fuel_type_id", type="integer", nullable=false, options={"default"="-1"})
     */
    private $fuelTypeId = -1;

    /**
     * @var int
     *
     * @ORM\Column(name="customer_id", type="integer", nullable=false, options={"unsigned"=true})
     */
    private $customerId = '0';

    /**
     * @var string|null
     *
     * @ORM\Column(name="payment_method_code", type="string", length=25, nullable=true)
     */
    private $paymentMethodCode;

    /**
     * @var bool
     *
     * @ORM\Column(name="payment_successful", type="boolean", nullable=false)
     */
    private $paymentSuccessful = '0';

    /**
     * @var string|null
     *
     * @ORM\Column(name="payment_transaction_id", type="string", length=100, nullable=true)
     */
    private $paymentTransactionId;

    /**
     * @var string|null
     *
     * @ORM\Column(name="payer_email", type="string", length=255, nullable=true)
     */
    private $payerEmail;

    /**
     * @var bool
     *
     * @ORM\Column(name="is_block", type="boolean", nullable=false)
     */
    private $isBlock = '0';

    /**
     * @var bool
     *
     * @ORM\Column(name="is_cancelled", type="boolean", nullable=false)
     */
    private $isCancelled = '0';

    /**
     * @var bool
     *
     * @ORM\Column(name="is_completed_early", type="boolean", nullable=false)
     */
    private $isCompletedEarly = '0';

    /**
     * @var string|null
     *
     * @ORM\Column(name="block_name", type="string", length=255, nullable=true)
     */
    private $blockName;

    /**
     * @var int
     *
     * @ORM\Column(name="blog_id", type="integer", nullable=false, options={"unsigned"=true})
     */
    private $blogId = '0';

    /**
     * @var string|null
     *
     * @ORM\Column(name="agent", type="string", length=255, nullable=true)
     */
    private $agent;

    public function getBookingId(): ?int
    {
        return $this->bookingId;
    }

    public function getBookingCode(): ?string
    {
        return $this->bookingCode;
    }

    public function setBookingCode(?string $bookingCode): self
    {
        $this->bookingCode = $bookingCode;

        return $this;
    }

    public function getCouponCode(): ?string
    {
        return $this->couponCode;
    }

    public function setCouponCode(string $couponCode): self
    {
        $this->couponCode = $couponCode;

        return $this;
    }

    public function getBookingTimestamp(): ?int
    {
        return $this->bookingTimestamp;
    }

    public function setBookingTimestamp(int $bookingTimestamp): self
    {
        $this->bookingTimestamp = $bookingTimestamp;

        return $this;
    }

    public function getLastEditTimestamp(): ?int
    {
        return $this->lastEditTimestamp;
    }

    public function setLastEditTimestamp(int $lastEditTimestamp): self
    {
        $this->lastEditTimestamp = $lastEditTimestamp;

        return $this;
    }

    public function getPickupTimestamp(): ?int
    {
        return $this->pickupTimestamp;
    }

    public function setPickupTimestamp(int $pickupTimestamp): self
    {
        $this->pickupTimestamp = $pickupTimestamp;

        return $this;
    }

    public function getReturnTimestamp(): ?int
    {
        return $this->returnTimestamp;
    }

    public function setReturnTimestamp(int $returnTimestamp): self
    {
        $this->returnTimestamp = $returnTimestamp;

        return $this;
    }

    public function getPickupLocationCode(): ?string
    {
        return $this->pickupLocationCode;
    }

    public function setPickupLocationCode(string $pickupLocationCode): self
    {
        $this->pickupLocationCode = $pickupLocationCode;

        return $this;
    }

    public function getReturnLocationCode(): ?string
    {
        return $this->returnLocationCode;
    }

    public function setReturnLocationCode(string $returnLocationCode): self
    {
        $this->returnLocationCode = $returnLocationCode;

        return $this;
    }

    public function getPartnerId(): ?int
    {
        return $this->partnerId;
    }

    public function setPartnerId(int $partnerId): self
    {
        $this->partnerId = $partnerId;

        return $this;
    }

    public function getManufacturerId(): ?int
    {
        return $this->manufacturerId;
    }

    public function setManufacturerId(int $manufacturerId): self
    {
        $this->manufacturerId = $manufacturerId;

        return $this;
    }

    public function getBodyTypeId(): ?int
    {
        return $this->bodyTypeId;
    }

    public function setBodyTypeId(int $bodyTypeId): self
    {
        $this->bodyTypeId = $bodyTypeId;

        return $this;
    }

    public function getTransmissionTypeId(): ?int
    {
        return $this->transmissionTypeId;
    }

    public function setTransmissionTypeId(int $transmissionTypeId): self
    {
        $this->transmissionTypeId = $transmissionTypeId;

        return $this;
    }

    public function getFuelTypeId(): ?int
    {
        return $this->fuelTypeId;
    }

    public function setFuelTypeId(int $fuelTypeId): self
    {
        $this->fuelTypeId = $fuelTypeId;

        return $this;
    }

    public function getCustomerId(): ?int
    {
        return $this->customerId;
    }

    public function setCustomerId(int $customerId): self
    {
        $this->customerId = $customerId;

        return $this;
    }

    public function getPaymentMethodCode(): ?string
    {
        return $this->paymentMethodCode;
    }

    public function setPaymentMethodCode(?string $paymentMethodCode): self
    {
        $this->paymentMethodCode = $paymentMethodCode;

        return $this;
    }

    public function getPaymentSuccessful(): ?bool
    {
        return $this->paymentSuccessful;
    }

    public function setPaymentSuccessful(bool $paymentSuccessful): self
    {
        $this->paymentSuccessful = $paymentSuccessful;

        return $this;
    }

    public function getPaymentTransactionId(): ?string
    {
        return $this->paymentTransactionId;
    }

    public function setPaymentTransactionId(?string $paymentTransactionId): self
    {
        $this->paymentTransactionId = $paymentTransactionId;

        return $this;
    }

    public function getPayerEmail(): ?string
    {
        return $this->payerEmail;
    }

    public function setPayerEmail(?string $payerEmail): self
    {
        $this->payerEmail = $payerEmail;

        return $this;
    }

    public function getIsBlock(): ?bool
    {
        return $this->isBlock;
    }

    public function setIsBlock(bool $isBlock): self
    {
        $this->isBlock = $isBlock;

        return $this;
    }

    public function getIsCancelled(): ?bool
    {
        return $this->isCancelled;
    }

    public function setIsCancelled(bool $isCancelled): self
    {
        $this->isCancelled = $isCancelled;

        return $this;
    }

    public function getIsCompletedEarly(): ?bool
    {
        return $this->isCompletedEarly;
    }

    public function setIsCompletedEarly(bool $isCompletedEarly): self
    {
        $this->isCompletedEarly = $isCompletedEarly;

        return $this;
    }

    public function getBlockName(): ?string
    {
        return $this->blockName;
    }

    public function setBlockName(?string $blockName): self
    {
        $this->blockName = $blockName;

        return $this;
    }

    public function getBlogId(): ?int
    {
        return $this->blogId;
    }

    public function setBlogId(int $blogId): self
    {
        $this->blogId = $blogId;

        return $this;
    }

    public function getAgent(): ?string
    {
        return $this->agent;
    }

    public function setAgent(?string $agent): self
    {
        $this->agent = $agent;

        return $this;
    }


}
