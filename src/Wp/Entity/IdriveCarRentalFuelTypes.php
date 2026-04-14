<?php

namespace App\Wp\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * IdriveCarRentalFuelTypes
 *
 * @ORM\Table(name="idrive_car_rental_fuel_types", indexes={@ORM\Index(name="blog_id", columns={"blog_id"})})
 * @ORM\Entity(repositoryClass="App\Wp\Repository\IdriveCarRentalFuelTypesRepository")
 */
class IdriveCarRentalFuelTypes
{
    /**
     * @var int
     *
     * @ORM\Column(name="fuel_type_id", type="integer", nullable=false, options={"unsigned"=true})
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="IDENTITY")
     */
    private $fuelTypeId;

    /**
     * @var string
     *
     * @ORM\Column(name="fuel_type_title", type="string", length=255, nullable=false)
     */
    private $fuelTypeTitle;

    /**
     * @var int
     *
     * @ORM\Column(name="blog_id", type="integer", nullable=false, options={"unsigned"=true})
     */
    private $blogId = '0';

    public function getFuelTypeId(): ?int
    {
        return $this->fuelTypeId;
    }

    public function getFuelTypeTitle(): ?string
    {
        return $this->fuelTypeTitle;
    }

    public function setFuelTypeTitle(string $fuelTypeTitle): self
    {
        $this->fuelTypeTitle = $fuelTypeTitle;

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
