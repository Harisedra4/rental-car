<?php

namespace App\Wp\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * IdriveCarRentalBenefits
 *
 * @ORM\Table(name="idrive_car_rental_benefits", indexes={@ORM\Index(name="benefit_order", columns={"benefit_order"}), @ORM\Index(name="blog_id", columns={"blog_id"})})
 * @ORM\Entity
 */
class IdriveCarRentalBenefits
{
    /**
     * @var int
     *
     * @ORM\Column(name="benefit_id", type="integer", nullable=false, options={"unsigned"=true})
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="IDENTITY")
     */
    private $benefitId;

    /**
     * @var string
     *
     * @ORM\Column(name="benefit_title", type="string", length=255, nullable=false)
     */
    private $benefitTitle;

    /**
     * @var string
     *
     * @ORM\Column(name="benefit_image", type="string", length=255, nullable=false)
     */
    private $benefitImage;

    /**
     * @var bool
     *
     * @ORM\Column(name="demo_benefit_image", type="boolean", nullable=false)
     */
    private $demoBenefitImage = '0';

    /**
     * @var int
     *
     * @ORM\Column(name="benefit_order", type="integer", nullable=false, options={"default"="1","unsigned"=true})
     */
    private $benefitOrder = 1;

    /**
     * @var int
     *
     * @ORM\Column(name="blog_id", type="integer", nullable=false, options={"unsigned"=true})
     */
    private $blogId = '0';

    public function getBenefitId(): ?int
    {
        return $this->benefitId;
    }

    public function getBenefitTitle(): ?string
    {
        return $this->benefitTitle;
    }

    public function setBenefitTitle(string $benefitTitle): self
    {
        $this->benefitTitle = $benefitTitle;

        return $this;
    }

    public function getBenefitImage(): ?string
    {
        return $this->benefitImage;
    }

    public function setBenefitImage(string $benefitImage): self
    {
        $this->benefitImage = $benefitImage;

        return $this;
    }

    public function getDemoBenefitImage(): ?bool
    {
        return $this->demoBenefitImage;
    }

    public function setDemoBenefitImage(bool $demoBenefitImage): self
    {
        $this->demoBenefitImage = $demoBenefitImage;

        return $this;
    }

    public function getBenefitOrder(): ?int
    {
        return $this->benefitOrder;
    }

    public function setBenefitOrder(int $benefitOrder): self
    {
        $this->benefitOrder = $benefitOrder;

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
