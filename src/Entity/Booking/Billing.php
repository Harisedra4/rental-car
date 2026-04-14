<?php

namespace App\Entity\Booking;

use App\Entity\Interfacable\TimeTraceableInterface;
use App\Entity\Traitable\TimeTraceableTrait;
use App\Repository\Booking\BillingRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

/**
 * @ORM\Entity(repositoryClass=BillingRepository::class)
 * @ORM\HasLifecycleCallbacks()
 */
class Billing implements TimeTraceableInterface
{
    use TimeTraceableTrait;

    /**
     * @ORM\Id
     * @ORM\GeneratedValue
     * @ORM\Column(type="integer")
     */
    private $id;

    /**
     * @ORM\Column(type="decimal", precision=10, scale=2, nullable=true)
     */
    private $rcfaFee;

    /**
     * @ORM\Column(type="decimal", precision=10, scale=2, nullable=true)
     */
    private $paymentModeCardPercent;

    /**
     * @ORM\Column(type="decimal", precision=10, scale=2, nullable=true)
     */
    private $paymentModeMobipaidPercent;

    /**
     * @ORM\Column(type="decimal", precision=12, scale=4, nullable=true)
     */
    private $paymentModeFxEuro;

    /**
     * @ORM\Column(type="decimal", precision=10, scale=2, nullable=true)
     */
    private $paymentModePayNowPercent;

    /**
     * @ORM\Column(type="decimal", precision=10, scale=2, nullable=true)
     */
    private $digiPlatformPercent;

    /**
     * @ORM\Column(type="decimal", precision=10, scale=2, nullable=true)
     */
    private $brandFeePercent;

    /**
     * @ORM\Column(type="decimal", precision=10, scale=2, nullable=true)
     */
    private $depositAmount;

    /**
     * @ORM\Column(type="decimal", precision=10, scale=2, nullable=true)
     */
    private $paymentAtDesk;

    /**
     * @ORM\Column(type="decimal", precision=10, scale=2, nullable=true)
     */
    private $insuranceDeposit;

    /**
     * @ORM\OneToOne(targetEntity=ManualBooking::class, mappedBy="billing", cascade={"persist", "remove"})
     */
    private $manualBooking;

    /**
     * @ORM\OneToMany(targetEntity=BillingItem::class, mappedBy="billing", cascade={"persist", "remove"}, orphanRemoval=true)
     * @ORM\OrderBy({"sortOrder" = "ASC"})
     *
     * @var Collection|BillingItem[]
     */
    private $items;

    public function __construct()
    {
        $this->items = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    /**
     * @return Collection|BillingItem[]
     */
    public function getItems(): Collection
    {
        return $this->items;
    }

    public function addItem(BillingItem $item): self
    {
        if (!$this->items->contains($item)) {
            $this->items[] = $item;
            $item->setBilling($this);
        }

        return $this;
    }

    public function removeItem(BillingItem $item): self
    {
        $this->items->removeElement($item);

        return $this;
    }

    /**
     * @param string $itemType
     */
    public function getItemByType($itemType): ?BillingItem
    {
        foreach ($this->items as $item) {
            if ($item->getItemType() === $itemType) {
                return $item;
            }
        }

        return null;
    }

    /**
     * @param string $itemType
     */
    public function getLineTotalForType($itemType): float
    {
        $item = $this->getItemByType($itemType);

        return $item ? $item->getLineTotalAmount() : 0.0;
    }

    public function getLineTotal(BillingItem $item): float
    {
        return $item->getLineTotalAmount();
    }

    public function getGrandTotal(): float
    {
        $sum = 0.0;
        foreach ($this->items as $item) {
            $sum += $item->getLineTotalAmount();
        }

        return $sum;
    }

    public function getExtrasSubTotal(): float
    {
        $sum = 0.0;
        foreach ($this->items as $item) {
            if ($item->getItemType() !== BillingItemIdentifier::RENTAL) {
                $sum += $item->getLineTotalAmount();
            }
        }

        return $sum;
    }

    /**
     * Sum amounts for a specific payment channel.
     *
     * @param string $channel 'mur', 'eur', 'pos', or 'online'
     */
    public function sumAmountForChannel(string $channel): float
    {
        switch ($channel) {
            case 'mur':
                return $this->sumAmountCashMur();
            case 'eur':
                return $this->sumAmountCashEur();
            case 'pos':
                return $this->sumAmountPos();
            case 'online':
                return $this->sumAmountOnline();
            default:
                return 0.0;
        }
    }

    public function sumAmountCashMur(): float
    {
        $sum = 0.0;
        foreach ($this->items as $item) {
            $sum += (float) $item->getAmountCashMur();
        }

        return $sum;
    }

    public function sumAmountCashEur(): float
    {
        $sum = 0.0;
        foreach ($this->items as $item) {
            $sum += (float) $item->getAmountCashEur();
        }

        return $sum;
    }

    public function sumAmountPos(): float
    {
        $sum = 0.0;
        foreach ($this->items as $item) {
            $sum += (float) $item->getAmountPos();
        }

        return $sum;
    }

    public function sumAmountOnline(): float
    {
        $sum = 0.0;
        foreach ($this->items as $item) {
            $sum += (float) $item->getAmountOnline();
        }

        return $sum;
    }

    /**
     * Sum extras amounts (excluding rental) for a specific payment channel.
     *
     * @param string $channel 'mur', 'eur', 'pos', or 'online'
     */
    public function sumExtrasAmountForChannel(string $channel): float
    {
        switch ($channel) {
            case 'mur':
                return $this->sumExtrasAmountCashMur();
            case 'eur':
                return $this->sumExtrasAmountCashEur();
            case 'pos':
                return $this->sumExtrasAmountPos();
            case 'online':
                return $this->sumExtrasAmountOnline();
            default:
                return 0.0;
        }
    }

    public function sumExtrasAmountCashMur(): float
    {
        return $this->sumColumnForItemsExcludingRental('getAmountCashMur');
    }

    public function sumExtrasAmountCashEur(): float
    {
        return $this->sumColumnForItemsExcludingRental('getAmountCashEur');
    }

    public function sumExtrasAmountPos(): float
    {
        return $this->sumColumnForItemsExcludingRental('getAmountPos');
    }

    public function sumExtrasAmountOnline(): float
    {
        return $this->sumColumnForItemsExcludingRental('getAmountOnline');
    }

    /**
     * @param string $getter
     */
    private function sumColumnForItemsExcludingRental($getter): float
    {
        $sum = 0.0;
        foreach ($this->items as $item) {
            if (BillingItemIdentifier::RENTAL === $item->getItemType()) {
                continue;
            }
            $sum += (float) $item->$getter();
        }

        return $sum;
    }

    public function sumGrandTotalForChannel(string $channel): float
    {
        switch ($channel) {
            case 'mur':
                return $this->sumAmountCashMur();
            case 'eur':
                return $this->sumAmountCashEur();
            case 'pos':
                return $this->sumAmountPos();
            case 'online':
                return $this->sumAmountOnline();
            default:
                return 0.0;
        }
    }

    public function getPayNowShareForChannel(string $channel): float
    {
        $pct = (float) ($this->getPaymentModePayNowPercent() ?? 0);

        return round(-1 * $this->sumGrandTotalForChannel($channel) * $pct / 100, 2);
    }

    public function getPayAtDeskShareForChannel(string $channel): float
    {
        return round($this->sumGrandTotalForChannel($channel) + $this->getPayNowShareForChannel($channel), 2);
    }

    /**
     * Base disbursement for a specific payment channel.
     * Formula: Pay @ Desk (channel) − extras subtotal (channel)
     *
     * @param string $channel 'mur', 'eur', 'pos', or 'online'
     */
    public function getDisbursementBaseForChannel(string $channel): float
    {
        switch ($channel) {
            case 'mur':
                return $this->getDisbursementBaseCashMur();
            case 'pos':
                return $this->getDisbursementBasePos();
            case 'online':
            case 'eur':
                // For online and eur, use the same logic as POS
                return round($this->sumAmountForChannel($channel) - $this->sumExtrasAmountForChannel($channel), 2);
            default:
                return 0.0;
        }
    }

    /**
     * RCFA fee amount for a specific payment channel.
     *
     * @param string $channel 'mur', 'eur', 'pos', or 'online'
     */
    public function getDisbursementRcfaAmountForChannel(string $channel): float
    {
        $base = $this->getDisbursementBaseForChannel($channel);
        $pct = (float) ($this->getRcfaFee() ?? 0);

        return round($base * $pct / 100, 2);
    }

    /**
     * Digi platform fee amount for a specific payment channel.
     *
     * @param string $channel 'mur', 'eur', 'pos', or 'online'
     */
    public function getDisbursementDigiAmountForChannel(string $channel): float
    {
        $base = $this->getDisbursementBaseForChannel($channel);
        $pct = (float) ($this->getDigiPlatformPercent() ?? 0);

        return round($base * $pct / 100, 2);
    }

    /**
     * Brand fee amount for a specific payment channel.
     *
     * @param string $channel 'mur', 'eur', 'pos', or 'online'
     */
    public function getDisbursementBrandAmountForChannel(string $channel): float
    {
        $base = $this->getDisbursementBaseForChannel($channel);
        $pct = (float) ($this->getBrandFeePercent() ?? 0);

        return round($base * $pct / 100, 2);
    }

    /**
     * Base disbursement (Cash MUR) : Pay @ Desk (Cash MUR) − extras subtotal (Cash MUR).
     */
    public function getDisbursementBaseCashMur(): float
    {
        $desk = (float) ($this->getPaymentAtDesk() ?? 0);

        return round($desk - $this->sumExtrasAmountCashMur(), 2);
    }

    public function getDisbursementRcfaAmountCashMur(): float
    {
        $base = $this->getDisbursementBaseCashMur();
        $pct = (float) ($this->getRcfaFee() ?? 0);

        return round($base * $pct / 100, 2);
    }

    public function getDisbursementDigiAmountCashMur(): float
    {
        $base = $this->getDisbursementBaseCashMur();
        $pct = (float) ($this->getDigiPlatformPercent() ?? 0);

        return round($base * $pct / 100, 2);
    }

    public function getDisbursementBrandAmountCashMur(): float
    {
        $base = $this->getDisbursementBaseCashMur();
        $pct = (float) ($this->getBrandFeePercent() ?? 0);

        return round($base * $pct / 100, 2);
    }

    /**
     * Base disbursement (POS) : Pay @ Desk (POS) − extras subtotal (POS).
     */
    public function getDisbursementBasePos(): float
    {
        return round($this->sumAmountPos() - $this->sumExtrasAmountPos(), 2);
    }

    public function getDisbursementRcfaAmountPos(): float
    {
        $base = $this->getDisbursementBasePos();
        $pct = (float) ($this->getRcfaFee() ?? 0);

        return round($base * $pct / 100, 2);
    }

    public function getDisbursementDigiAmountPos(): float
    {
        $base = $this->getDisbursementBasePos();
        $pct = (float) ($this->getDigiPlatformPercent() ?? 0);

        return round($base * $pct / 100, 2);
    }

    public function getDisbursementBrandAmountPos(): float
    {
        $base = $this->getDisbursementBasePos();
        $pct = (float) ($this->getBrandFeePercent() ?? 0);

        return round($base * $pct / 100, 2);
    }

    public function getRcfaFee(): ?float
    {
        return null !== $this->rcfaFee ? (float) $this->rcfaFee : null;
    }

    public function setRcfaFee($rcfaFee): self
    {
        $this->rcfaFee = $rcfaFee;

        return $this;
    }

    public function getPaymentModeCardPercent(): ?float
    {
        return null !== $this->paymentModeCardPercent ? (float) $this->paymentModeCardPercent : null;
    }

    public function setPaymentModeCardPercent($paymentModeCardPercent): self
    {
        $this->paymentModeCardPercent = $paymentModeCardPercent;

        return $this;
    }

    public function getPaymentModeMobipaidPercent(): ?float
    {
        return null !== $this->paymentModeMobipaidPercent ? (float) $this->paymentModeMobipaidPercent : null;
    }

    public function setPaymentModeMobipaidPercent($paymentModeMobipaidPercent): self
    {
        $this->paymentModeMobipaidPercent = $paymentModeMobipaidPercent;

        return $this;
    }

    public function getPaymentModeFxEuro(): ?float
    {
        return null !== $this->paymentModeFxEuro ? (float) $this->paymentModeFxEuro : null;
    }

    public function setPaymentModeFxEuro($paymentModeFxEuro): self
    {
        $this->paymentModeFxEuro = $paymentModeFxEuro;

        return $this;
    }

    public function getPaymentModePayNowPercent(): ?float
    {
        return null !== $this->paymentModePayNowPercent ? (float) $this->paymentModePayNowPercent : null;
    }

    public function setPaymentModePayNowPercent($paymentModePayNowPercent): self
    {
        $this->paymentModePayNowPercent = $paymentModePayNowPercent;

        return $this;
    }

    public function getDigiPlatformPercent(): ?float
    {
        return null !== $this->digiPlatformPercent ? (float) $this->digiPlatformPercent : null;
    }

    public function setDigiPlatformPercent($digiPlatformPercent): self
    {
        $this->digiPlatformPercent = $digiPlatformPercent;

        return $this;
    }

    public function getBrandFeePercent(): ?float
    {
        return null !== $this->brandFeePercent ? (float) $this->brandFeePercent : null;
    }

    public function setBrandFeePercent($brandFeePercent): self
    {
        $this->brandFeePercent = $brandFeePercent;

        return $this;
    }

    public function getDepositAmount(): ?float
    {
        return null !== $this->depositAmount ? (float) $this->depositAmount : null;
    }

    public function setDepositAmount($depositAmount): self
    {
        $this->depositAmount = $depositAmount;

        return $this;
    }

    public function getPaymentAtDesk(): ?float
    {
        return null !== $this->paymentAtDesk ? (float) $this->paymentAtDesk : null;
    }

    public function setPaymentAtDesk($paymentAtDesk): self
    {
        $this->paymentAtDesk = $paymentAtDesk;

        return $this;
    }

    public function getInsuranceDeposit(): ?float
    {
        return null !== $this->insuranceDeposit ? (float) $this->insuranceDeposit : null;
    }

    public function setInsuranceDeposit($insuranceDeposit): self
    {
        $this->insuranceDeposit = $insuranceDeposit;

        return $this;
    }

    public function getManualBooking(): ?ManualBooking
    {
        return $this->manualBooking;
    }

    public function setManualBooking(?ManualBooking $manualBooking): self
    {
        if ($manualBooking === null && $this->manualBooking !== null) {
            $this->manualBooking->setBilling(null);
        }

        if ($manualBooking !== null && $manualBooking->getBilling() !== $this) {
            $manualBooking->setBilling($this);
        }

        $this->manualBooking = $manualBooking;

        return $this;
    }
}
