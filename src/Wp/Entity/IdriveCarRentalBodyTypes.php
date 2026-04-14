<?php

namespace App\Wp\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * IdriveCarRentalBodyTypes
 *
 * @ORM\Table(name="idrive_car_rental_body_types", indexes={@ORM\Index(name="blog_id", columns={"blog_id"}), @ORM\Index(name="body_type_order", columns={"body_type_order"})})
 * @ORM\Entity
 */
class IdriveCarRentalBodyTypes
{
    /**
     * @var int
     *
     * @ORM\Column(name="body_type_id", type="integer", nullable=false, options={"unsigned"=true})
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="IDENTITY")
     */
    private $bodyTypeId;

    /**
     * @var string
     *
     * @ORM\Column(name="body_type_title", type="string", length=255, nullable=false)
     */
    private $bodyTypeTitle;

    /**
     * @var int
     *
     * @ORM\Column(name="body_type_order", type="integer", nullable=false, options={"default"="1","unsigned"=true})
     */
    private $bodyTypeOrder = 1;

    /**
     * @var int
     *
     * @ORM\Column(name="blog_id", type="integer", nullable=false, options={"unsigned"=true})
     */
    private $blogId = '0';

    public function getBodyTypeId(): ?int
    {
        return $this->bodyTypeId;
    }

    public function getBodyTypeTitle(): ?string
    {
        return $this->bodyTypeTitle;
    }

    public function setBodyTypeTitle(string $bodyTypeTitle): self
    {
        $this->bodyTypeTitle = $bodyTypeTitle;

        return $this;
    }

    public function getBodyTypeOrder(): ?int
    {
        return $this->bodyTypeOrder;
    }

    public function setBodyTypeOrder(int $bodyTypeOrder): self
    {
        $this->bodyTypeOrder = $bodyTypeOrder;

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
