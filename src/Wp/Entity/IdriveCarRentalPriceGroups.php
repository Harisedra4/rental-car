<?php

namespace App\Wp\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * IdriveCarRentalPriceGroups
 *
 * @ORM\Table(name="idrive_car_rental_price_groups", indexes={@ORM\Index(name="blog_id", columns={"blog_id"}), @ORM\Index(name="partner_id", columns={"partner_id"})})
 * @ORM\Entity
 */
class IdriveCarRentalPriceGroups
{
    /**
     * @var int
     *
     * @ORM\Column(name="price_group_id", type="integer", nullable=false, options={"unsigned"=true})
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="IDENTITY")
     */
    private $priceGroupId;

    /**
     * @var int
     *
     * @ORM\Column(name="partner_id", type="integer", nullable=false, options={"unsigned"=true})
     */
    private $partnerId = '0';

    /**
     * @var string
     *
     * @ORM\Column(name="price_group_name", type="string", length=255, nullable=false)
     */
    private $priceGroupName;

    /**
     * @var int
     *
     * @ORM\Column(name="blog_id", type="integer", nullable=false, options={"unsigned"=true})
     */
    private $blogId = '0';

    public function __toString()
    {
        return $this->getPriceGroupName();
    }

    public function getPriceGroupId(): ?int
    {
        return $this->priceGroupId;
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

    public function getPriceGroupName(): ?string
    {
        return $this->priceGroupName;
    }

    public function setPriceGroupName(string $priceGroupName): self
    {
        $this->priceGroupName = $priceGroupName;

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
