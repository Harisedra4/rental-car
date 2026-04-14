<?php

namespace App\Wp\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * IdrivePopularpoststransients
 *
 * @ORM\Table(name="idrive_popularpoststransients")
 * @ORM\Entity
 */
class IdrivePopularpoststransients
{
    /**
     * @var int
     *
     * @ORM\Column(name="ID", type="bigint", nullable=false)
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="IDENTITY")
     */
    private $id;

    /**
     * @var string
     *
     * @ORM\Column(name="tkey", type="string", length=191, nullable=false)
     */
    private $tkey;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="tkey_date", type="datetime", nullable=false)
     */
    private $tkeyDate;

    public function getId(): ?string
    {
        return $this->id;
    }

    public function getTkey(): ?string
    {
        return $this->tkey;
    }

    public function setTkey(string $tkey): self
    {
        $this->tkey = $tkey;

        return $this;
    }

    public function getTkeyDate(): ?\DateTimeInterface
    {
        return $this->tkeyDate;
    }

    public function setTkeyDate(\DateTimeInterface $tkeyDate): self
    {
        $this->tkeyDate = $tkeyDate;

        return $this;
    }


}
