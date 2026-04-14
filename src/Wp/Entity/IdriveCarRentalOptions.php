<?php

namespace App\Wp\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * IdriveCarRentalOptions
 *
 * @ORM\Table(name="idrive_car_rental_options", indexes={@ORM\Index(name="blog_id", columns={"blog_id"}), @ORM\Index(name="extra_id", columns={"extra_id"}), @ORM\Index(name="item_id", columns={"item_id"})})
 * @ORM\Entity
 */
class IdriveCarRentalOptions
{
    /**
     * @var int
     *
     * @ORM\Column(name="option_id", type="integer", nullable=false, options={"unsigned"=true})
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="IDENTITY")
     */
    private $optionId;

    /**
     * @var int
     *
     * @ORM\Column(name="item_id", type="integer", nullable=false, options={"unsigned"=true})
     */
    private $itemId = '0';

    /**
     * @var int
     *
     * @ORM\Column(name="extra_id", type="integer", nullable=false, options={"unsigned"=true})
     */
    private $extraId = '0';

    /**
     * @var string
     *
     * @ORM\Column(name="option_name", type="string", length=255, nullable=false)
     */
    private $optionName;

    /**
     * @var int
     *
     * @ORM\Column(name="blog_id", type="integer", nullable=false, options={"unsigned"=true})
     */
    private $blogId = '0';

    public function getOptionId(): ?int
    {
        return $this->optionId;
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

    public function getExtraId(): ?int
    {
        return $this->extraId;
    }

    public function setExtraId(int $extraId): self
    {
        $this->extraId = $extraId;

        return $this;
    }

    public function getOptionName(): ?string
    {
        return $this->optionName;
    }

    public function setOptionName(string $optionName): self
    {
        $this->optionName = $optionName;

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
