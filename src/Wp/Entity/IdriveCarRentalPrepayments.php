<?php

namespace App\Wp\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * IdriveCarRentalPrepayments
 *
 * @ORM\Table(name="idrive_car_rental_prepayments", indexes={@ORM\Index(name="blog_id", columns={"blog_id"}), @ORM\Index(name="period", columns={"period_from", "period_till"})})
 * @ORM\Entity
 */
class IdriveCarRentalPrepayments
{
    /**
     * @var int
     *
     * @ORM\Column(name="prepayment_id", type="integer", nullable=false, options={"unsigned"=true})
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="IDENTITY")
     */
    private $prepaymentId;

    /**
     * @var int
     *
     * @ORM\Column(name="period_from", type="integer", nullable=false, options={"unsigned"=true})
     */
    private $periodFrom = '0';

    /**
     * @var int
     *
     * @ORM\Column(name="period_till", type="integer", nullable=false, options={"unsigned"=true})
     */
    private $periodTill = '0';

    /**
     * @var bool
     *
     * @ORM\Column(name="item_prices_included", type="boolean", nullable=false, options={"default"="1"})
     */
    private $itemPricesIncluded = true;

    /**
     * @var bool
     *
     * @ORM\Column(name="item_deposits_included", type="boolean", nullable=false)
     */
    private $itemDepositsIncluded = '0';

    /**
     * @var bool
     *
     * @ORM\Column(name="extra_prices_included", type="boolean", nullable=false, options={"default"="1"})
     */
    private $extraPricesIncluded = true;

    /**
     * @var bool
     *
     * @ORM\Column(name="extra_deposits_included", type="boolean", nullable=false)
     */
    private $extraDepositsIncluded = '0';

    /**
     * @var bool
     *
     * @ORM\Column(name="pickup_fees_included", type="boolean", nullable=false, options={"default"="1"})
     */
    private $pickupFeesIncluded = true;

    /**
     * @var bool
     *
     * @ORM\Column(name="distance_fees_included", type="boolean", nullable=false, options={"default"="1"})
     */
    private $distanceFeesIncluded = true;

    /**
     * @var bool
     *
     * @ORM\Column(name="return_fees_included", type="boolean", nullable=false, options={"default"="1"})
     */
    private $returnFeesIncluded = true;

    /**
     * @var string
     *
     * @ORM\Column(name="prepayment_percentage", type="decimal", precision=10, scale=2, nullable=false, options={"default"="0.00"})
     */
    private $prepaymentPercentage = '0.00';

    /**
     * @var int
     *
     * @ORM\Column(name="blog_id", type="integer", nullable=false, options={"unsigned"=true})
     */
    private $blogId = '0';

    public function getPrepaymentId(): ?int
    {
        return $this->prepaymentId;
    }

    public function getPeriodFrom(): ?int
    {
        return $this->periodFrom;
    }

    public function setPeriodFrom(int $periodFrom): self
    {
        $this->periodFrom = $periodFrom;

        return $this;
    }

    public function getPeriodTill(): ?int
    {
        return $this->periodTill;
    }

    public function setPeriodTill(int $periodTill): self
    {
        $this->periodTill = $periodTill;

        return $this;
    }

    public function getItemPricesIncluded(): ?bool
    {
        return $this->itemPricesIncluded;
    }

    public function setItemPricesIncluded(bool $itemPricesIncluded): self
    {
        $this->itemPricesIncluded = $itemPricesIncluded;

        return $this;
    }

    public function getItemDepositsIncluded(): ?bool
    {
        return $this->itemDepositsIncluded;
    }

    public function setItemDepositsIncluded(bool $itemDepositsIncluded): self
    {
        $this->itemDepositsIncluded = $itemDepositsIncluded;

        return $this;
    }

    public function getExtraPricesIncluded(): ?bool
    {
        return $this->extraPricesIncluded;
    }

    public function setExtraPricesIncluded(bool $extraPricesIncluded): self
    {
        $this->extraPricesIncluded = $extraPricesIncluded;

        return $this;
    }

    public function getExtraDepositsIncluded(): ?bool
    {
        return $this->extraDepositsIncluded;
    }

    public function setExtraDepositsIncluded(bool $extraDepositsIncluded): self
    {
        $this->extraDepositsIncluded = $extraDepositsIncluded;

        return $this;
    }

    public function getPickupFeesIncluded(): ?bool
    {
        return $this->pickupFeesIncluded;
    }

    public function setPickupFeesIncluded(bool $pickupFeesIncluded): self
    {
        $this->pickupFeesIncluded = $pickupFeesIncluded;

        return $this;
    }

    public function getDistanceFeesIncluded(): ?bool
    {
        return $this->distanceFeesIncluded;
    }

    public function setDistanceFeesIncluded(bool $distanceFeesIncluded): self
    {
        $this->distanceFeesIncluded = $distanceFeesIncluded;

        return $this;
    }

    public function getReturnFeesIncluded(): ?bool
    {
        return $this->returnFeesIncluded;
    }

    public function setReturnFeesIncluded(bool $returnFeesIncluded): self
    {
        $this->returnFeesIncluded = $returnFeesIncluded;

        return $this;
    }

    public function getPrepaymentPercentage(): ?string
    {
        return $this->prepaymentPercentage;
    }

    public function setPrepaymentPercentage(string $prepaymentPercentage): self
    {
        $this->prepaymentPercentage = $prepaymentPercentage;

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
