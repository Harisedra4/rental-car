<?php

namespace App\Wp\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * IdriveCarRentalExtras
 *
 * @ORM\Table(name="idrive_car_rental_extras", indexes={@ORM\Index(name="blog_id", columns={"blog_id"}), @ORM\Index(name="extra_sku", columns={"extra_sku"}), @ORM\Index(name="item_id", columns={"item_id"}), @ORM\Index(name="partner_id", columns={"partner_id"})})
 * @ORM\Entity
 */
class IdriveCarRentalExtras
{
    /**
     * @var int
     *
     * @ORM\Column(name="extra_id", type="integer", nullable=false, options={"unsigned"=true})
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="IDENTITY")
     */
    private $extraId;

    /**
     * @var string
     *
     * @ORM\Column(name="extra_sku", type="string", length=50, nullable=false)
     */
    private $extraSku;

    /**
     * @var int
     *
     * @ORM\Column(name="partner_id", type="integer", nullable=false, options={"unsigned"=true})
     */
    private $partnerId = '0';

    /**
     * @var int
     *
     * @ORM\Column(name="item_id", type="integer", nullable=false, options={"unsigned"=true})
     */
    private $itemId = '0';

    /**
     * @var string
     *
     * @ORM\Column(name="extra_name", type="string", length=255, nullable=false)
     */
    private $extraName;

    /**
     * @var string
     *
     * @ORM\Column(name="price", type="decimal", precision=10, scale=2, nullable=false, options={"default"="0.00"})
     */
    private $price = '0.00';

    /**
     * @var bool
     *
     * @ORM\Column(name="price_type", type="boolean", nullable=false, options={"default"="1"})
     */
    private $priceType = true;

    /**
     * @var string
     *
     * @ORM\Column(name="fixed_rental_deposit", type="decimal", precision=10, scale=2, nullable=false, options={"default"="0.00"})
     */
    private $fixedRentalDeposit = '0.00';

    /**
     * @var int
     *
     * @ORM\Column(name="units_in_stock", type="integer", nullable=false, options={"default"="1","unsigned"=true})
     */
    private $unitsInStock = 1;

    /**
     * @var int
     *
     * @ORM\Column(name="max_units_per_booking", type="integer", nullable=false, options={"default"="1","unsigned"=true})
     */
    private $maxUnitsPerBooking = 1;

    /**
     * @var bool
     *
     * @ORM\Column(name="options_display_mode", type="boolean", nullable=false, options={"default"="1"})
     */
    private $optionsDisplayMode = true;

    /**
     * @var string
     *
     * @ORM\Column(name="options_measurement_unit", type="string", length=25, nullable=false)
     */
    private $optionsMeasurementUnit;

    /**
     * @var int
     *
     * @ORM\Column(name="blog_id", type="integer", nullable=false, options={"unsigned"=true})
     */
    private $blogId = '0';

    public function getExtraId(): ?int
    {
        return $this->extraId;
    }

    public function getExtraSku(): ?string
    {
        return $this->extraSku;
    }

    public function setExtraSku(string $extraSku): self
    {
        $this->extraSku = $extraSku;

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

    public function getItemId(): ?int
    {
        return $this->itemId;
    }

    public function setItemId(int $itemId): self
    {
        $this->itemId = $itemId;

        return $this;
    }

    public function getExtraName(): ?string
    {
        return $this->extraName;
    }

    public function setExtraName(string $extraName): self
    {
        $this->extraName = $extraName;

        return $this;
    }

    public function getPrice(): ?string
    {
        return $this->price;
    }

    public function setPrice(string $price): self
    {
        $this->price = $price;

        return $this;
    }

    public function getPriceType(): ?bool
    {
        return $this->priceType;
    }

    public function setPriceType(bool $priceType): self
    {
        $this->priceType = $priceType;

        return $this;
    }

    public function getFixedRentalDeposit(): ?string
    {
        return $this->fixedRentalDeposit;
    }

    public function setFixedRentalDeposit(string $fixedRentalDeposit): self
    {
        $this->fixedRentalDeposit = $fixedRentalDeposit;

        return $this;
    }

    public function getUnitsInStock(): ?int
    {
        return $this->unitsInStock;
    }

    public function setUnitsInStock(int $unitsInStock): self
    {
        $this->unitsInStock = $unitsInStock;

        return $this;
    }

    public function getMaxUnitsPerBooking(): ?int
    {
        return $this->maxUnitsPerBooking;
    }

    public function setMaxUnitsPerBooking(int $maxUnitsPerBooking): self
    {
        $this->maxUnitsPerBooking = $maxUnitsPerBooking;

        return $this;
    }

    public function getOptionsDisplayMode(): ?bool
    {
        return $this->optionsDisplayMode;
    }

    public function setOptionsDisplayMode(bool $optionsDisplayMode): self
    {
        $this->optionsDisplayMode = $optionsDisplayMode;

        return $this;
    }

    public function getOptionsMeasurementUnit(): ?string
    {
        return $this->optionsMeasurementUnit;
    }

    public function setOptionsMeasurementUnit(string $optionsMeasurementUnit): self
    {
        $this->optionsMeasurementUnit = $optionsMeasurementUnit;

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
