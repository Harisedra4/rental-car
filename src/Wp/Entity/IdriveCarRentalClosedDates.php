<?php

namespace App\Wp\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * IdriveCarRentalClosedDates
 *
 * @ORM\Table(name="idrive_car_rental_closed_dates", indexes={@ORM\Index(name="blog_id", columns={"blog_id"}), @ORM\Index(name="closed_date", columns={"closed_date"}), @ORM\Index(name="location_code", columns={"location_code"})})
 * @ORM\Entity
 */
class IdriveCarRentalClosedDates
{
    /**
     * @var int
     *
     * @ORM\Column(name="id", type="integer", nullable=false)
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="IDENTITY")
     */
    private $id;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="closed_date", type="date", nullable=false, options={"default"="0000-00-00"})
     */
    private $closedDate = '0000-00-00';

    /**
     * @var string
     *
     * @ORM\Column(name="location_code", type="string", length=50, nullable=false)
     */
    private $locationCode;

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

    public function getClosedDate(): ?\DateTimeInterface
    {
        return $this->closedDate;
    }

    public function setClosedDate(\DateTimeInterface $closedDate): self
    {
        $this->closedDate = $closedDate;

        return $this;
    }

    public function getLocationCode(): ?string
    {
        return $this->locationCode;
    }

    public function setLocationCode(string $locationCode): self
    {
        $this->locationCode = $locationCode;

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
