<?php

namespace App\Wp\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * IdriveCarRentalItemFeatures
 *
 * @ORM\Table(name="idrive_car_rental_item_features", indexes={@ORM\Index(name="blog_id", columns={"blog_id"}), @ORM\Index(name="feature_id", columns={"feature_id"}), @ORM\Index(name="item_id", columns={"item_id"})})
 * @ORM\Entity
 */
class IdriveCarRentalItemFeatures
{
    /**
     *
     * @var IdriveCarRentalItems|null
     * @ORM\Id
     * @ORM\ManyToOne(targetEntity=IdriveCarRentalItems::class, inversedBy="features")
     * @ORM\JoinColumn(name="item_id", referencedColumnName="item_id", nullable=true)
     */
    private $item = null;

    /**
     * @var IdriveCarRentalFeatures|null
     * @ORM\Id
     * @ORM\ManyToOne(targetEntity=IdriveCarRentalFeatures::class, inversedBy="items")
     * @ORM\JoinColumn(name="feature_id", referencedColumnName="feature_id", nullable=true)
     */
    private $feature = null;

    /**
     * @var int
     *
     * @ORM\Column(name="blog_id", type="integer", nullable=false, options={"unsigned"=true})
     */
    private $blogId = '0';

    public function getItem(): ?IdriveCarRentalItems
    {
        return $this->item;
    }

    public function setItem(?IdriveCarRentalItems $item): IdriveCarRentalItemFeatures
    {
        $this->item = $item;
        return $this;
    }

    public function getFeature(): ?IdriveCarRentalFeatures
    {
        return $this->feature;
    }

    public function setFeature(?IdriveCarRentalFeatures $feature): IdriveCarRentalItemFeatures
    {
        $this->feature = $feature;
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
