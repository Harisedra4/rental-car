<?php

namespace App\Wp\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * IdriveCarRentalDiscounts
 *
 * @ORM\Table(name="idrive_car_rental_discounts", indexes={@ORM\Index(name="blog_id", columns={"blog_id"}), @ORM\Index(name="coupon_discount", columns={"coupon_discount"}), @ORM\Index(name="discount_percentage", columns={"discount_percentage"}), @ORM\Index(name="discount_type", columns={"discount_type"}), @ORM\Index(name="extra_id", columns={"extra_id"}), @ORM\Index(name="period", columns={"period_from", "period_till"}), @ORM\Index(name="price_plan_id", columns={"price_plan_id"})})
 * @ORM\Entity
 */
class IdriveCarRentalDiscounts
{
    /**
     * @var int
     *
     * @ORM\Column(name="discount_id", type="integer", nullable=false, options={"unsigned"=true})
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="IDENTITY")
     */
    private $discountId;

    /**
     * @var bool
     *
     * @ORM\Column(name="discount_type", type="boolean", nullable=false, options={"default"="1"})
     */
    private $discountType = true;

    /**
     * @var bool
     *
     * @ORM\Column(name="coupon_discount", type="boolean", nullable=false)
     */
    private $couponDiscount = '0';

    /**
     * @var int
     *
     * @ORM\Column(name="price_plan_id", type="integer", nullable=false, options={"unsigned"=true})
     */
    private $pricePlanId = '0';

    /**
     * @var int
     *
     * @ORM\Column(name="extra_id", type="integer", nullable=false, options={"unsigned"=true})
     */
    private $extraId = '0';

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
     * @var string
     *
     * @ORM\Column(name="discount_percentage", type="decimal", precision=10, scale=3, nullable=false, options={"default"="0.000"})
     */
    private $discountPercentage = '0.000';

    /**
     * @var int
     *
     * @ORM\Column(name="blog_id", type="integer", nullable=false, options={"unsigned"=true})
     */
    private $blogId = '0';

    public function getDiscountId(): ?int
    {
        return $this->discountId;
    }

    public function getDiscountType(): ?bool
    {
        return $this->discountType;
    }

    public function setDiscountType(bool $discountType): self
    {
        $this->discountType = $discountType;

        return $this;
    }

    public function getCouponDiscount(): ?bool
    {
        return $this->couponDiscount;
    }

    public function setCouponDiscount(bool $couponDiscount): self
    {
        $this->couponDiscount = $couponDiscount;

        return $this;
    }

    public function getPricePlanId(): ?int
    {
        return $this->pricePlanId;
    }

    public function setPricePlanId(int $pricePlanId): self
    {
        $this->pricePlanId = $pricePlanId;

        return $this;
    }

    public function getExtraId(): ?int
    {
        return $this->extraId;
    }

    public function setExtraId(int $extraId): self
    {
        $this->extraId = $extraId;

        return $this;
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

    public function getDiscountPercentage(): ?string
    {
        return $this->discountPercentage;
    }

    public function setDiscountPercentage(string $discountPercentage): self
    {
        $this->discountPercentage = $discountPercentage;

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
