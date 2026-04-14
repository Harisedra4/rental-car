<?php

namespace App\Wp\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * IdriveCarRentalDistances
 *
 * @ORM\Table(name="idrive_car_rental_distances", indexes={@ORM\Index(name="blog_id", columns={"blog_id"}), @ORM\Index(name="pickup_location_id", columns={"pickup_location_id"}), @ORM\Index(name="return_location_id", columns={"return_location_id"})})
 * @ORM\Entity
 */
class IdriveCarRentalDistances
{
    /**
     * @var int
     *
     * @ORM\Column(name="distance_id", type="integer", nullable=false, options={"unsigned"=true})
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="IDENTITY")
     */
    private $distanceId;

    /**
     * @var int
     *
     * @ORM\Column(name="pickup_location_id", type="integer", nullable=false, options={"unsigned"=true})
     */
    private $pickupLocationId = '0';

    /**
     * @var int
     *
     * @ORM\Column(name="return_location_id", type="integer", nullable=false, options={"unsigned"=true})
     */
    private $returnLocationId = '0';

    /**
     * @var bool
     *
     * @ORM\Column(name="show_distance", type="boolean", nullable=false, options={"default"="1"})
     */
    private $showDistance = true;

    /**
     * @var string
     *
     * @ORM\Column(name="distance", type="decimal", precision=10, scale=1, nullable=false, options={"default"="0.0"})
     */
    private $distance = '0.0';

    /**
     * @var string
     *
     * @ORM\Column(name="distance_fee", type="decimal", precision=10, scale=2, nullable=false, options={"default"="0.00"})
     */
    private $distanceFee = '0.00';

    /**
     * @var int
     *
     * @ORM\Column(name="blog_id", type="integer", nullable=false, options={"unsigned"=true})
     */
    private $blogId = '0';

    public function getDistanceId(): ?int
    {
        return $this->distanceId;
    }

    public function getPickupLocationId(): ?int
    {
        return $this->pickupLocationId;
    }

    public function setPickupLocationId(int $pickupLocationId): self
    {
        $this->pickupLocationId = $pickupLocationId;

        return $this;
    }

    public function getReturnLocationId(): ?int
    {
        return $this->returnLocationId;
    }

    public function setReturnLocationId(int $returnLocationId): self
    {
        $this->returnLocationId = $returnLocationId;

        return $this;
    }

    public function getShowDistance(): ?bool
    {
        return $this->showDistance;
    }

    public function setShowDistance(bool $showDistance): self
    {
        $this->showDistance = $showDistance;

        return $this;
    }

    public function getDistance(): ?string
    {
        return $this->distance;
    }

    public function setDistance(string $distance): self
    {
        $this->distance = $distance;

        return $this;
    }

    public function getDistanceFee(): ?string
    {
        return $this->distanceFee;
    }

    public function setDistanceFee(string $distanceFee): self
    {
        $this->distanceFee = $distanceFee;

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
