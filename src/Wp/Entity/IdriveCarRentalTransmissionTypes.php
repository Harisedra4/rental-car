<?php

namespace App\Wp\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * IdriveCarRentalTransmissionTypes
 *
 * @ORM\Table(name="idrive_car_rental_transmission_types", indexes={@ORM\Index(name="blog_id", columns={"blog_id"})})
 * @ORM\Entity(repositoryClass="App\Wp\Repository\IdriveCarRentalTransmissionTypesRepository")
 */
class IdriveCarRentalTransmissionTypes
{
    /**
     * @var int
     *
     * @ORM\Column(name="transmission_type_id", type="integer", nullable=false, options={"unsigned"=true})
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="IDENTITY")
     */
    private $transmissionTypeId;

    /**
     * @var string
     *
     * @ORM\Column(name="transmission_type_title", type="string", length=255, nullable=false)
     */
    private $transmissionTypeTitle;

    /**
     * @var int
     *
     * @ORM\Column(name="blog_id", type="integer", nullable=false, options={"unsigned"=true})
     */
    private $blogId = '0';

    public function getTransmissionTypeId(): ?int
    {
        return $this->transmissionTypeId;
    }

    public function getTransmissionTypeTitle(): ?string
    {
        return $this->transmissionTypeTitle;
    }

    public function setTransmissionTypeTitle(string $transmissionTypeTitle): self
    {
        $this->transmissionTypeTitle = $transmissionTypeTitle;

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
