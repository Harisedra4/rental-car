<?php

namespace App\Wp\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * IdriveCarRentalManufacturers - Marque de voiture
 *
 * @ORM\Table(name="idrive_car_rental_manufacturers", indexes={@ORM\Index(name="blog_id", columns={"blog_id"})})
 * @ORM\Entity
 */
class IdriveCarRentalManufacturers
{
    /**
     * @var int
     *
     * @ORM\Column(name="manufacturer_id", type="integer", nullable=false, options={"unsigned"=true})
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="IDENTITY")
     */
    private $manufacturerId;

    /**
     * @var string
     *
     * @ORM\Column(name="manufacturer_title", type="string", length=255, nullable=false)
     */
    private $manufacturerTitle;

    /**
     * @var string
     *
     * @ORM\Column(name="manufacturer_logo", type="string", length=255, nullable=false)
     */
    private $manufacturerLogo;

    /**
     * @var bool
     *
     * @ORM\Column(name="demo_manufacturer_logo", type="boolean", nullable=false)
     */
    private $demoManufacturerLogo = '0';

    /**
     * @var int
     *
     * @ORM\Column(name="blog_id", type="integer", nullable=false, options={"unsigned"=true})
     */
    private $blogId = '0';

    public function getManufacturerId(): ?int
    {
        return $this->manufacturerId;
    }

    public function getManufacturerTitle(): ?string
    {
        return $this->manufacturerTitle;
    }

    public function setManufacturerTitle(string $manufacturerTitle): self
    {
        $this->manufacturerTitle = $manufacturerTitle;

        return $this;
    }

    public function getManufacturerLogo(): ?string
    {
        return $this->manufacturerLogo;
    }

    public function setManufacturerLogo(string $manufacturerLogo): self
    {
        $this->manufacturerLogo = $manufacturerLogo;

        return $this;
    }

    public function getDemoManufacturerLogo(): ?bool
    {
        return $this->demoManufacturerLogo;
    }

    public function setDemoManufacturerLogo(bool $demoManufacturerLogo): self
    {
        $this->demoManufacturerLogo = $demoManufacturerLogo;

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
