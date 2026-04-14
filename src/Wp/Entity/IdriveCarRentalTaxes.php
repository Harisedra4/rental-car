<?php

namespace App\Wp\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * IdriveCarRentalTaxes
 *
 * @ORM\Table(name="idrive_car_rental_taxes", indexes={@ORM\Index(name="blog_id", columns={"blog_id"}), @ORM\Index(name="location", columns={"location_id", "location_type"})})
 * @ORM\Entity
 */
class IdriveCarRentalTaxes
{
    /**
     * @var int
     *
     * @ORM\Column(name="tax_id", type="integer", nullable=false, options={"unsigned"=true})
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="IDENTITY")
     */
    private $taxId;

    /**
     * @var string
     *
     * @ORM\Column(name="tax_name", type="string", length=100, nullable=false)
     */
    private $taxName;

    /**
     * @var int
     *
     * @ORM\Column(name="location_id", type="integer", nullable=false, options={"unsigned"=true})
     */
    private $locationId = '0';

    /**
     * @var bool
     *
     * @ORM\Column(name="location_type", type="boolean", nullable=false, options={"default"="1"})
     */
    private $locationType = true;

    /**
     * @var string
     *
     * @ORM\Column(name="tax_percentage", type="decimal", precision=10, scale=2, nullable=false, options={"default"="0.00"})
     */
    private $taxPercentage = '0.00';

    /**
     * @var int
     *
     * @ORM\Column(name="blog_id", type="integer", nullable=false, options={"unsigned"=true})
     */
    private $blogId = '0';

    public function getTaxId(): ?int
    {
        return $this->taxId;
    }

    public function getTaxName(): ?string
    {
        return $this->taxName;
    }

    public function setTaxName(string $taxName): self
    {
        $this->taxName = $taxName;

        return $this;
    }

    public function getLocationId(): ?int
    {
        return $this->locationId;
    }

    public function setLocationId(int $locationId): self
    {
        $this->locationId = $locationId;

        return $this;
    }

    public function getLocationType(): ?bool
    {
        return $this->locationType;
    }

    public function setLocationType(bool $locationType): self
    {
        $this->locationType = $locationType;

        return $this;
    }

    public function getTaxPercentage(): ?string
    {
        return $this->taxPercentage;
    }

    public function setTaxPercentage(string $taxPercentage): self
    {
        $this->taxPercentage = $taxPercentage;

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
