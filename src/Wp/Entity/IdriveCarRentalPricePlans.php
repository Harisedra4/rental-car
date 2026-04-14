<?php

namespace App\Wp\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * IdriveCarRentalPricePlans
 *
 * @ORM\Table(name="idrive_car_rental_price_plans", indexes={@ORM\Index(name="blog_id", columns={"blog_id"}), @ORM\Index(name="coupon_code", columns={"coupon_code"}), @ORM\Index(name="period", columns={"start_timestamp", "end_timestamp"}), @ORM\Index(name="price_group_id", columns={"price_group_id"}), @ORM\Index(name="seasonal_price", columns={"seasonal_price"})})
 * @ORM\Entity
 */
class IdriveCarRentalPricePlans
{
    /**
     * @var int
     *
     * @ORM\Column(name="price_plan_id", type="integer", nullable=false, options={"unsigned"=true})
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="IDENTITY")
     */
    private $pricePlanId;

    /**
     * @var int
     *
     * @ORM\Column(name="price_group_id", type="integer", nullable=false, options={"unsigned"=true})
     */
    private $priceGroupId = '0';

    /**
     * @var string
     *
     * @ORM\Column(name="coupon_code", type="string", length=50, nullable=false)
     */
    private $couponCode;

    /**
     * @var int
     *
     * @ORM\Column(name="start_timestamp", type="integer", nullable=false, options={"unsigned"=true})
     */
    private $startTimestamp = '0';

    /**
     * @var int
     *
     * @ORM\Column(name="end_timestamp", type="integer", nullable=false, options={"unsigned"=true})
     */
    private $endTimestamp = '0';

    /**
     * @var string
     *
     * @ORM\Column(name="daily_rate_mon", type="decimal", precision=10, scale=2, nullable=false, options={"default"="0.00"})
     */
    private $dailyRateMon = '0.00';

    /**
     * @var string
     *
     * @ORM\Column(name="daily_rate_tue", type="decimal", precision=10, scale=2, nullable=false, options={"default"="0.00"})
     */
    private $dailyRateTue = '0.00';

    /**
     * @var string
     *
     * @ORM\Column(name="daily_rate_wed", type="decimal", precision=10, scale=2, nullable=false, options={"default"="0.00"})
     */
    private $dailyRateWed = '0.00';

    /**
     * @var string
     *
     * @ORM\Column(name="daily_rate_thu", type="decimal", precision=10, scale=2, nullable=false, options={"default"="0.00"})
     */
    private $dailyRateThu = '0.00';

    /**
     * @var string
     *
     * @ORM\Column(name="daily_rate_fri", type="decimal", precision=10, scale=2, nullable=false, options={"default"="0.00"})
     */
    private $dailyRateFri = '0.00';

    /**
     * @var string
     *
     * @ORM\Column(name="daily_rate_sat", type="decimal", precision=10, scale=2, nullable=false, options={"default"="0.00"})
     */
    private $dailyRateSat = '0.00';

    /**
     * @var string
     *
     * @ORM\Column(name="daily_rate_sun", type="decimal", precision=10, scale=2, nullable=false, options={"default"="0.00"})
     */
    private $dailyRateSun = '0.00';

    /**
     * @var string
     *
     * @ORM\Column(name="hourly_rate_mon", type="decimal", precision=10, scale=2, nullable=false, options={"default"="0.00"})
     */
    private $hourlyRateMon = '0.00';

    /**
     * @var string
     *
     * @ORM\Column(name="hourly_rate_tue", type="decimal", precision=10, scale=2, nullable=false, options={"default"="0.00"})
     */
    private $hourlyRateTue = '0.00';

    /**
     * @var string
     *
     * @ORM\Column(name="hourly_rate_wed", type="decimal", precision=10, scale=2, nullable=false, options={"default"="0.00"})
     */
    private $hourlyRateWed = '0.00';

    /**
     * @var string
     *
     * @ORM\Column(name="hourly_rate_thu", type="decimal", precision=10, scale=2, nullable=false, options={"default"="0.00"})
     */
    private $hourlyRateThu = '0.00';

    /**
     * @var string
     *
     * @ORM\Column(name="hourly_rate_fri", type="decimal", precision=10, scale=2, nullable=false, options={"default"="0.00"})
     */
    private $hourlyRateFri = '0.00';

    /**
     * @var string
     *
     * @ORM\Column(name="hourly_rate_sat", type="decimal", precision=10, scale=2, nullable=false, options={"default"="0.00"})
     */
    private $hourlyRateSat = '0.00';

    /**
     * @var string
     *
     * @ORM\Column(name="hourly_rate_sun", type="decimal", precision=10, scale=2, nullable=false, options={"default"="0.00"})
     */
    private $hourlyRateSun = '0.00';

    /**
     * @var bool
     *
     * @ORM\Column(name="seasonal_price", type="boolean", nullable=false)
     */
    private $seasonalPrice = '0';

    /**
     * @var int
     *
     * @ORM\Column(name="blog_id", type="integer", nullable=false, options={"unsigned"=true})
     */
    private $blogId = '0';

    public function getPricePlanId(): ?int
    {
        return $this->pricePlanId;
    }

    public function getPriceGroupId(): ?int
    {
        return $this->priceGroupId;
    }

    public function setPriceGroupId(int $priceGroupId): self
    {
        $this->priceGroupId = $priceGroupId;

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

    public function getStartTimestamp(): ?int
    {
        return $this->startTimestamp;
    }

    public function setStartTimestamp(int $startTimestamp): self
    {
        $this->startTimestamp = $startTimestamp;

        return $this;
    }

    public function getEndTimestamp(): ?int
    {
        return $this->endTimestamp;
    }

    public function setEndTimestamp(int $endTimestamp): self
    {
        $this->endTimestamp = $endTimestamp;

        return $this;
    }

    public function getDailyRateMon(): ?string
    {
        return $this->dailyRateMon;
    }

    public function setDailyRateMon(string $dailyRateMon): self
    {
        $this->dailyRateMon = $dailyRateMon;

        return $this;
    }

    public function getDailyRateTue(): ?string
    {
        return $this->dailyRateTue;
    }

    public function setDailyRateTue(string $dailyRateTue): self
    {
        $this->dailyRateTue = $dailyRateTue;

        return $this;
    }

    public function getDailyRateWed(): ?string
    {
        return $this->dailyRateWed;
    }

    public function setDailyRateWed(string $dailyRateWed): self
    {
        $this->dailyRateWed = $dailyRateWed;

        return $this;
    }

    public function getDailyRateThu(): ?string
    {
        return $this->dailyRateThu;
    }

    public function setDailyRateThu(string $dailyRateThu): self
    {
        $this->dailyRateThu = $dailyRateThu;

        return $this;
    }

    public function getDailyRateFri(): ?string
    {
        return $this->dailyRateFri;
    }

    public function setDailyRateFri(string $dailyRateFri): self
    {
        $this->dailyRateFri = $dailyRateFri;

        return $this;
    }

    public function getDailyRateSat(): ?string
    {
        return $this->dailyRateSat;
    }

    public function setDailyRateSat(string $dailyRateSat): self
    {
        $this->dailyRateSat = $dailyRateSat;

        return $this;
    }

    public function getDailyRateSun(): ?string
    {
        return $this->dailyRateSun;
    }

    public function setDailyRateSun(string $dailyRateSun): self
    {
        $this->dailyRateSun = $dailyRateSun;

        return $this;
    }

    public function getHourlyRateMon(): ?string
    {
        return $this->hourlyRateMon;
    }

    public function setHourlyRateMon(string $hourlyRateMon): self
    {
        $this->hourlyRateMon = $hourlyRateMon;

        return $this;
    }

    public function getHourlyRateTue(): ?string
    {
        return $this->hourlyRateTue;
    }

    public function setHourlyRateTue(string $hourlyRateTue): self
    {
        $this->hourlyRateTue = $hourlyRateTue;

        return $this;
    }

    public function getHourlyRateWed(): ?string
    {
        return $this->hourlyRateWed;
    }

    public function setHourlyRateWed(string $hourlyRateWed): self
    {
        $this->hourlyRateWed = $hourlyRateWed;

        return $this;
    }

    public function getHourlyRateThu(): ?string
    {
        return $this->hourlyRateThu;
    }

    public function setHourlyRateThu(string $hourlyRateThu): self
    {
        $this->hourlyRateThu = $hourlyRateThu;

        return $this;
    }

    public function getHourlyRateFri(): ?string
    {
        return $this->hourlyRateFri;
    }

    public function setHourlyRateFri(string $hourlyRateFri): self
    {
        $this->hourlyRateFri = $hourlyRateFri;

        return $this;
    }

    public function getHourlyRateSat(): ?string
    {
        return $this->hourlyRateSat;
    }

    public function setHourlyRateSat(string $hourlyRateSat): self
    {
        $this->hourlyRateSat = $hourlyRateSat;

        return $this;
    }

    public function getHourlyRateSun(): ?string
    {
        return $this->hourlyRateSun;
    }

    public function setHourlyRateSun(string $hourlyRateSun): self
    {
        $this->hourlyRateSun = $hourlyRateSun;

        return $this;
    }

    public function getSeasonalPrice(): ?bool
    {
        return $this->seasonalPrice;
    }

    public function setSeasonalPrice(bool $seasonalPrice): self
    {
        $this->seasonalPrice = $seasonalPrice;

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
