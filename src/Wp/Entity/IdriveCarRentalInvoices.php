<?php

namespace App\Wp\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * IdriveCarRentalInvoices
 *
 * @ORM\Table(name="idrive_car_rental_invoices", indexes={@ORM\Index(name="blog_id", columns={"blog_id"})})
 * @ORM\Entity
 */
class IdriveCarRentalInvoices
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
     * @var string
     *
     * @ORM\Column(name="customer_name", type="string", length=255, nullable=false)
     */
    private $customerName;

    /**
     * @var string
     *
     * @ORM\Column(name="customer_email", type="string", length=255, nullable=false)
     */
    private $customerEmail;

    /**
     * @var string
     *
     * @ORM\Column(name="grand_total", type="string", length=15, nullable=false, options={"default"="$ 0.00"})
     */
    private $grandTotal = '$ 0.00';

    /**
     * @var string
     *
     * @ORM\Column(name="fixed_deposit_amount", type="string", length=15, nullable=false, options={"default"="$ 0.00"})
     */
    private $fixedDepositAmount = '$ 0.00';

    /**
     * @var string
     *
     * @ORM\Column(name="total_pay_now", type="string", length=15, nullable=false, options={"default"="$ 0.00"})
     */
    private $totalPayNow = '$ 0.00';

    /**
     * @var string
     *
     * @ORM\Column(name="total_pay_later", type="string", length=15, nullable=false, options={"default"="$ 0.00"})
     */
    private $totalPayLater = '$ 0.00';

    /**
     * @var string
     *
     * @ORM\Column(name="pickup_location", type="string", length=255, nullable=false)
     */
    private $pickupLocation;

    /**
     * @var string
     *
     * @ORM\Column(name="return_location", type="string", length=255, nullable=false)
     */
    private $returnLocation;

    /**
     * @var string
     *
     * @ORM\Column(name="invoice", type="text", length=0, nullable=false)
     */
    private $invoice;

    /**
     * @var int
     *
     * @ORM\Column(name="blog_id", type="integer", nullable=false, options={"unsigned"=true})
     */
    private $blogId = '0';

    public function getBookingId(): ?int
    {
        return $this->bookingId;
    }

    public function getCustomerName(): ?string
    {
        return $this->customerName;
    }

    public function setCustomerName(string $customerName): self
    {
        $this->customerName = $customerName;

        return $this;
    }

    public function getCustomerEmail(): ?string
    {
        return $this->customerEmail;
    }

    public function setCustomerEmail(string $customerEmail): self
    {
        $this->customerEmail = $customerEmail;

        return $this;
    }

    public function getGrandTotal(): ?string
    {
        return $this->grandTotal;
    }

    public function setGrandTotal(string $grandTotal): self
    {
        $this->grandTotal = $grandTotal;

        return $this;
    }

    public function getFixedDepositAmount(): ?string
    {
        return $this->fixedDepositAmount;
    }

    public function setFixedDepositAmount(string $fixedDepositAmount): self
    {
        $this->fixedDepositAmount = $fixedDepositAmount;

        return $this;
    }

    public function getTotalPayNow(): ?string
    {
        return $this->totalPayNow;
    }

    public function setTotalPayNow(string $totalPayNow): self
    {
        $this->totalPayNow = $totalPayNow;

        return $this;
    }

    public function getTotalPayLater(): ?string
    {
        return $this->totalPayLater;
    }

    public function setTotalPayLater(string $totalPayLater): self
    {
        $this->totalPayLater = $totalPayLater;

        return $this;
    }

    public function getPickupLocation(): ?string
    {
        return $this->pickupLocation;
    }

    public function setPickupLocation(string $pickupLocation): self
    {
        $this->pickupLocation = $pickupLocation;

        return $this;
    }

    public function getReturnLocation(): ?string
    {
        return $this->returnLocation;
    }

    public function setReturnLocation(string $returnLocation): self
    {
        $this->returnLocation = $returnLocation;

        return $this;
    }

    public function getInvoice(): ?string
    {
        return $this->invoice;
    }

    public function setInvoice(string $invoice): self
    {
        $this->invoice = $invoice;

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


}
