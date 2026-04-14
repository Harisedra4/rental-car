<?php

namespace App\Wp\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * IdriveCarRentalItemLocations
 *
 * @ORM\Table(name="idrive_car_rental_item_locations", indexes={@ORM\Index(name="blog_id", columns={"blog_id"}), @ORM\Index(name="item_id", columns={"item_id"}), @ORM\Index(name="location", columns={"location_id", "location_type"})})
 * @ORM\Entity
 */
class IdriveCarRentalItemLocations
{

    /**
     * @var int
     * @ORM\Id
     * @ORM\Column(name="item_id", type="integer", nullable=false, options={"unsigned"=true})
     */
    private $itemId = '0';

    /**
     * @var int
     *
     * @ORM\Column(name="location_id", type="integer", nullable=false, options={"unsigned"=true})
     * @ORM\Id
     */
    private $locationId = '0';

    /**
     * @var bool
     *
     * @ORM\Column(name="location_type", type="boolean", nullable=false, options={"default"="1"})
     */
    private $locationType = true;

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

    public function getItemId(): ?int
    {
        return $this->itemId;
    }

    public function setItemId(int $itemId): self
    {
        $this->itemId = $itemId;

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
