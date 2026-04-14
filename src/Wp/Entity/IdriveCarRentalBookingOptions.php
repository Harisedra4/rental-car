<?php

namespace App\Wp\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * IdriveCarRentalBookingOptions
 *
 * @ORM\Table(name="idrive_car_rental_booking_options", indexes={@ORM\Index(name="blog_id", columns={"blog_id"}), @ORM\Index(name="booking_id", columns={"booking_id"}), @ORM\Index(name="extra_sku", columns={"extra_sku"}), @ORM\Index(name="item_sku", columns={"item_sku"}), @ORM\Index(name="option_id", columns={"option_id"})})
 * @ORM\Entity
 */
class IdriveCarRentalBookingOptions
{

    /**
     * @var int
     *
     * @ORM\Column(name="booking_id", type="integer", nullable=false, options={"unsigned"=true})
     * @ORM\Id
     */
    private $bookingId = '0';

    /**
     * @var string
     *
     * @ORM\Column(name="item_sku", type="string", length=50, nullable=false)
     */
    private $itemSku;

    /**
     * @var string
     *
     * @ORM\Column(name="extra_sku", type="string", length=50, nullable=false)
     */
    private $extraSku;

    /**
     * @var int
     *
     * @ORM\Column(name="option_id", type="integer", nullable=false, options={"unsigned"=true})
     * @ORM\Id
     */
    private $optionId = '0';

    /**
     * @var int
     *
     * @ORM\Column(name="units_booked", type="integer", nullable=false, options={"default"="1"})
     */
    private $unitsBooked = 1;

    /**
     * @var int
     *
     * @ORM\Column(name="blog_id", type="integer", nullable=false, options={"unsigned"=true})
     */
    private $blogId = '0';

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getBookingId(): ?int
    {
        return $this->bookingId;
    }

    public function setBookingId(int $bookingId): self
    {
        $this->bookingId = $bookingId;

        return $this;
    }

    public function getItemSku(): ?string
    {
        return $this->itemSku;
    }

    public function setItemSku(string $itemSku): self
    {
        $this->itemSku = $itemSku;

        return $this;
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

    public function getOptionId(): ?int
    {
        return $this->optionId;
    }

    public function setOptionId(int $optionId): self
    {
        $this->optionId = $optionId;

        return $this;
    }

    public function getUnitsBooked(): ?int
    {
        return $this->unitsBooked;
    }

    public function setUnitsBooked(int $unitsBooked): self
    {
        $this->unitsBooked = $unitsBooked;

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
