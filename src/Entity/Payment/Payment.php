<?php

namespace App\Entity\Payment;

use App\Entity\Booking\Booking;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

/**
 * @ORM\Entity(repositoryClass="App\Repository\Payment\PaymentRepository")
 * @ORM\HasLifecycleCallbacks()
 */
class Payment
{
    const PAYMENT_ITEM_BOOKING = 'Booking';

    const PAYMENT_ITEM_HOURS = 'Hours';
    const PAYMENT_ITEM_DAYS = 'Days';
    const PAYMENT_ITEM_DRIVER = 'Driver';
    const PAYMENT_ITEM_MILEAGE = 'Mileage';
    const PAYMENT_ITEM_DRIVER_ADD = 'Additional Driver';
    const PAYMENT_ITEM_CDW = 'CDW';
    const PAYMENT_ITEM_BABY_SEAT = 'Baby Seat';
    const PAYMENT_ITEM_GPS = 'GPS';
    const PAYMENT_ITEM_WIFI = 'WiFi';
    const PAYMENT_ITEM_ONE_WAY_RETURN = 'One Way Return';
    const PAYMENT_ITEM_ROOF_RACK = 'Roof Rack';
    const PAYMENT_ITEM_PRAM = 'Pram';
    const PAYMENT_ITEM_FUEL = 'Fuel';
    const PAYMENT_ITEM_REPAIRS = 'Repairs';
    const PAYMENT_ITEM_OTHER = 'Others';

    const PAYMENT_ITEMS = [
        self::PAYMENT_ITEM_HOURS,
        self::PAYMENT_ITEM_DAYS,
        self::PAYMENT_ITEM_DRIVER,
        self::PAYMENT_ITEM_MILEAGE,
        self::PAYMENT_ITEM_DRIVER_ADD,
        self::PAYMENT_ITEM_CDW,
        self::PAYMENT_ITEM_BABY_SEAT,
        self::PAYMENT_ITEM_GPS,
        self::PAYMENT_ITEM_WIFI,
        self::PAYMENT_ITEM_ONE_WAY_RETURN,
        self::PAYMENT_ITEM_ROOF_RACK,
        self::PAYMENT_ITEM_PRAM,
        self::PAYMENT_ITEM_FUEL,
        self::PAYMENT_ITEM_REPAIRS,
        self::PAYMENT_ITEM_OTHER,
    ];

    /**
     * @ORM\Id()
     * @ORM\GeneratedValue()
     * @ORM\Column(type="integer")
     */
    private $id;

    /**
     * @ORM\OneToMany(targetEntity="App\Entity\Payment\PaymentItem", mappedBy="payment", orphanRemoval=true)
     */
    private $items;

    /**
     * @ORM\OneToOne(targetEntity="App\Entity\Booking\Booking", mappedBy="payment", cascade={"persist", "remove"})
     */
    private $booking;

    /**
     * @ORM\Column(type="decimal", precision=10, scale=2, nullable=true)
     */
    private $toCarSupplier;

    /**
     * @ORM\Column(type="decimal", precision=10, scale=2, nullable=true)
     */
    private $toServiceProvider;

    /**
     * @ORM\Column(type="decimal", precision=10, scale=2, nullable=true)
     */
    private $rcfaFee;

    /**
     * @ORM\Column(type="decimal", precision=10, scale=2, nullable=true)
     */
    private $adminFee;

    /**
     * Montant Digi Platform (c), aligné sur le calcul billing POS.
     *
     * @ORM\Column(type="decimal", precision=10, scale=2, nullable=true)
     */
    private $digiPlatformFee;

    /**
     * Montant Brand Fee (d), aligné sur le calcul billing POS.
     *
     * @ORM\Column(type="decimal", precision=10, scale=2, nullable=true)
     */
    private $brandFee;

    /**
     * @ORM\Column(type="decimal", precision=10, scale=2, nullable=true)
     */
    private $atDesk;

    /**
     * @ORM\Column(type="string", length=50, nullable=true)
     */
    private $paymentMethod;

    /**
     * @ORM\Column(type="decimal", precision=10, scale=2, nullable=true)
     */
    private $paymentAmount;

    public function __construct()
    {
        $this->items = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    /**
     * @return Collection|PaymentItem[]
     */
    public function getItems(): Collection
    {
        return $this->items;
    }

    public function addItem(PaymentItem $item): self
    {
        if (!$this->items->contains($item)) {
            $this->items[] = $item;
            $item->setPayment($this);
        }

        return $this;
    }

    public function removeItem(PaymentItem $item): self
    {
        if ($this->items->contains($item)) {
            $this->items->removeElement($item);
            // set the owning side to null (unless already changed)
            if ($item->getPayment() === $this) {
                $item->setPayment(null);
            }
        }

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
        $newPayment = $booking === null ? null : $this;
        if ($newPayment !== $booking->getPayment()) {
            $booking->setPayment($newPayment);
        }

        return $this;
    }

    public function getTotalAmount(): float
    {
        $totalAmount = 0.0;
        foreach ($this->items as $item) {
            $totalAmount += (float) $item->getTotalAmount();
        }

        return round($totalAmount, 2);
    }

    public function getDeposit(): float
    {
        return round((float) ($this->paymentAmount ?? 0), 2);
    }

    public function getDue(): float
    {
        return round($this->getTotalAmount() - $this->getDeposit(), 2);
    }

    public function removeAllItems()
    {
        $this->items->clear();
    }

    public function getToCarSupplier(): ?float
    {
        return null !== $this->toCarSupplier ? (float) $this->toCarSupplier : null;
    }

    public function setToCarSupplier(?float $toCarSupplier): self
    {
        $this->toCarSupplier = $toCarSupplier;

        return $this;
    }

    public function getToServiceProvider(): ?float
    {
        return null !== $this->toServiceProvider ? (float) $this->toServiceProvider : null;
    }

    public function setToServiceProvider(?float $toServiceProvider): self
    {
        $this->toServiceProvider = $toServiceProvider;

        return $this;
    }

    public function getRcfaFee(): ?float
    {
        return null !== $this->rcfaFee ? (float) $this->rcfaFee : null;
    }

    public function setRcfaFee(?float $rcfaFee): self
    {
        $this->rcfaFee = $rcfaFee;

        return $this;
    }

    public function getAdminFee(): ?float
    {
        return null !== $this->adminFee ? (float) $this->adminFee : null;
    }

    public function setAdminFee(?float $adminFee): self
    {
        $this->adminFee = $adminFee;

        return $this;
    }

    public function getDigiPlatformFee(): ?float
    {
        return null !== $this->digiPlatformFee ? (float) $this->digiPlatformFee : null;
    }

    public function setDigiPlatformFee(?float $digiPlatformFee): self
    {
        $this->digiPlatformFee = $digiPlatformFee;

        return $this;
    }

    public function getBrandFee(): ?float
    {
        return null !== $this->brandFee ? (float) $this->brandFee : null;
    }

    public function setBrandFee(?float $brandFee): self
    {
        $this->brandFee = $brandFee;

        return $this;
    }

    public function getAtDesk(): ?float
    {
        return null !== $this->atDesk ? (float) $this->atDesk : null;
    }

    public function setAtDesk(?float $atDesk): self
    {
        $this->atDesk = $atDesk;

        return $this;
    }

    public function getPaymentMethod(): ?string
    {
        return $this->paymentMethod;
    }

    public function setPaymentMethod(?string $paymentMethod): self
    {
        $this->paymentMethod = $paymentMethod;

        return $this;
    }

    public function getPaymentAmount(): ?float
    {
        return null !== $this->paymentAmount ? (float) $this->paymentAmount : null;
    }

    public function setPaymentAmount(?float $paymentAmount): self
    {
        $this->paymentAmount = $paymentAmount;

        return $this;
    }
}
