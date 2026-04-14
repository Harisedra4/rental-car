<?php

namespace App\Wp\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * IdriveCarRentalSettings
 *
 * @ORM\Table(name="idrive_car_rental_settings", uniqueConstraints={@ORM\UniqueConstraint(name="conf_key", columns={"conf_key", "blog_id"})})
 * @ORM\Entity
 */
class IdriveCarRentalSettings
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
     * @var string
     *
     * @ORM\Column(name="conf_key", type="string", length=100, nullable=false)
     */
    private $confKey;

    /**
     * @var string
     *
     * @ORM\Column(name="conf_value", type="string", length=255, nullable=false)
     */
    private $confValue;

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

    public function getConfKey(): ?string
    {
        return $this->confKey;
    }

    public function setConfKey(string $confKey): self
    {
        $this->confKey = $confKey;

        return $this;
    }

    public function getConfValue(): ?string
    {
        return $this->confValue;
    }

    public function setConfValue(string $confValue): self
    {
        $this->confValue = $confValue;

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
