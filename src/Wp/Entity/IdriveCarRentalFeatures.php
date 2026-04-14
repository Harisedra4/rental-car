<?php

namespace App\Wp\Entity;

use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

/**
 * IdriveCarRentalFeatures
 *
 * @ORM\Table(name="idrive_car_rental_features", indexes={@ORM\Index(name="blog_id", columns={"blog_id"}), @ORM\Index(name="display_in_item_list", columns={"display_in_item_list"})})
 * @ORM\Entity
 */
class IdriveCarRentalFeatures
{
    /**
     * @var int
     *
     * @ORM\Column(name="feature_id", type="integer", nullable=false, options={"unsigned"=true})
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="IDENTITY")
     */
    private $featureId;

    /**
     * @var string
     *
     * @ORM\Column(name="feature_title", type="string", length=255, nullable=false)
     */
    private $featureTitle;

    /**
     * @var bool
     *
     * @ORM\Column(name="display_in_item_list", type="boolean", nullable=false)
     */
    private $displayInItemList = '0';

    /**
     * @var int
     *
     * @ORM\Column(name="blog_id", type="integer", nullable=false, options={"unsigned"=true})
     */
    private $blogId = '0';

    /**
     * @var IdriveCarRentalItemFeatures[]|null
     * @ORM\OneToMany(targetEntity=IdriveCarRentalItemFeatures::class, mappedBy="feature")
     */
    private $items;

    public function __construct()
    {
        $this->items = new ArrayCollection();
    }


    /**
     * @return Collection<int, IdriveCarRentalItemFeatures>
     */
    public function getItems(): Collection
    {
        return $this->items;
    }

    public function addFeature(IdriveCarRentalItemFeatures $itemFeatures): self
    {
        if (!$this->items->contains($itemFeatures)) {
            $this->items[] = $itemFeatures;
            $itemFeatures->setFeature($this);
        }

        return $this;
    }

    public function removeFeature(IdriveCarRentalItemFeatures $itemFeatures): self
    {
        if ($this->items->removeElement($itemFeatures)) {
            // set the owning side to null (unless already changed)
            if ($itemFeatures->getFeature() === $this) {
                $itemFeatures->setFeature(null);
            }
        }

        return $this;
    }

    public function getFeatureId(): ?int
    {
        return $this->featureId;
    }

    public function getFeatureTitle(): ?string
    {
        return $this->featureTitle;
    }

    public function setFeatureTitle(string $featureTitle): self
    {
        $this->featureTitle = $featureTitle;

        return $this;
    }

    public function getDisplayInItemList(): ?bool
    {
        return $this->displayInItemList;
    }

    public function setDisplayInItemList(bool $displayInItemList): self
    {
        $this->displayInItemList = $displayInItemList;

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
