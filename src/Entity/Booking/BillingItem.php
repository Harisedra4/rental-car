<?php

namespace App\Entity\Booking;

use App\Repository\Booking\BillingItemRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;

/**
 * @ORM\Entity(repositoryClass=BillingItemRepository::class)
 * @ORM\Table(
 *     name="billing_item",
 *     uniqueConstraints={
 *         @ORM\UniqueConstraint(name="billing_item_billing_id_item_type_unique", columns={"billing_id", "item_type"})
 *     }
 * )
 * @UniqueEntity(fields={"billing", "itemType"}, message="This billing already has a line for this item type.")
 */
class BillingItem
{
    /**
     * @ORM\Id
     * @ORM\GeneratedValue
     * @ORM\Column(type="integer")
     */
    private $id;

    /**
     * @ORM\ManyToOne(targetEntity=Billing::class, inversedBy="items")
     * @ORM\JoinColumn(nullable=false, onDelete="CASCADE")
     */
    private $billing;

    /**
     * @ORM\Column(name="item_type", type="string", length=32)
     */
    private $itemType;

    /**
     * @ORM\Column(name="sort_order", type="smallint")
     */
    private $sortOrder = 0;

    /**
     * @ORM\Column(type="integer", nullable=true)
     */
    private $days;

    /**
     * @ORM\Column(type="integer")
     */
    private $quantity = 0;

    /**
     * @ORM\Column(type="decimal", precision=10, scale=2)
     */
    private $unitPrice = '0.00';

    /**
     * @ORM\Column(type="decimal", precision=10, scale=2)
     */
    private $amountCashMur = '0.00';

    /**
     * @ORM\Column(type="decimal", precision=10, scale=2)
     */
    private $amountCashEur = '0.00';

    /**
     * @ORM\Column(type="decimal", precision=10, scale=2)
     */
    private $amountPos = '0.00';

    /**
     * @ORM\Column(type="decimal", precision=10, scale=2)
     */
    private $amountOnline = '0.00';

    /**
     * @param string $itemType
     */
    public static function createForBilling(Billing $billing, $itemType, $sortOrder): BillingItem
    {
        $item = new self();
        $item->setBilling($billing)
            ->setItemType($itemType)
            ->setSortOrder($sortOrder);

        return $item;
    }

    public function getId(): ?int
    {
        return $this->id;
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

    public function getItemType(): ?string
    {
        return $this->itemType;
    }

    /**
     * @param string $itemType
     */
    public function setItemType($itemType): self
    {
        $this->itemType = $itemType;

        return $this;
    }

    public function getSortOrder(): int
    {
        return (int) $this->sortOrder;
    }

    public function setSortOrder($sortOrder): self
    {
        $this->sortOrder = (int) $sortOrder;

        return $this;
    }

    public function getDays(): ?int
    {
        return $this->days;
    }

    public function setDays($days): self
    {
        $this->days = $days;

        return $this;
    }

    public function getQuantity(): int
    {
        return (int) $this->quantity;
    }

    public function setQuantity($quantity): self
    {
        $this->quantity = (int) $quantity;

        return $this;
    }

    /**
     * @return float|string
     */
    public function getUnitPrice()
    {
        return $this->unitPrice;
    }

    /**
     * @param float|string $unitPrice
     */
    public function setUnitPrice($unitPrice): self
    {
        $this->unitPrice = $unitPrice;

        return $this;
    }

    /**
     * @return float|string
     */
    public function getAmountCashMur()
    {
        return $this->amountCashMur;
    }

    /**
     * @param float|string $amountCashMur
     */
    public function setAmountCashMur($amountCashMur): self
    {
        $this->amountCashMur = $amountCashMur;

        return $this;
    }

    /**
     * @return float|string
     */
    public function getAmountCashEur()
    {
        return $this->amountCashEur;
    }

    /**
     * @param float|string $amountCashEur
     */
    public function setAmountCashEur($amountCashEur): self
    {
        $this->amountCashEur = $amountCashEur;

        return $this;
    }

    /**
     * @return float|string
     */
    public function getAmountPos()
    {
        return $this->amountPos;
    }

    /**
     * @param float|string $amountPos
     */
    public function setAmountPos($amountPos): self
    {
        $this->amountPos = $amountPos;

        return $this;
    }

    /**
     * @return float|string
     */
    public function getAmountOnline()
    {
        return $this->amountOnline;
    }

    /**
     * @param float|string $amountOnline
     */
    public function setAmountOnline($amountOnline): self
    {
        $this->amountOnline = $amountOnline;

        return $this;
    }

    public function getLineTotalAmount(): float
    {
        return
            (float) $this->amountCashMur
            + (float) $this->amountCashEur
            + (float) $this->amountPos
            + (float) $this->amountOnline;
    }

    /**
     * @return string
     */
    public function getItemLabel()
    {
        return BillingItemIdentifier::labelFor($this->itemType);
    }
}
