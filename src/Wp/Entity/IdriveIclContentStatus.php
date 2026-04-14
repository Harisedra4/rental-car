<?php

namespace App\Wp\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * IdriveIclContentStatus
 *
 * @ORM\Table(name="idrive_icl_content_status", indexes={@ORM\Index(name="nid", columns={"nid"})})
 * @ORM\Entity
 */
class IdriveIclContentStatus
{
    /**
     * @var int
     *
     * @ORM\Column(name="rid", type="bigint", nullable=false)
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="IDENTITY")
     */
    private $rid;

    /**
     * @var int
     *
     * @ORM\Column(name="nid", type="bigint", nullable=false)
     */
    private $nid;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="timestamp", type="datetime", nullable=false)
     */
    private $timestamp;

    /**
     * @var string
     *
     * @ORM\Column(name="md5", type="string", length=32, nullable=false)
     */
    private $md5;

    public function getRid(): ?string
    {
        return $this->rid;
    }

    public function getNid(): ?string
    {
        return $this->nid;
    }

    public function setNid(string $nid): self
    {
        $this->nid = $nid;

        return $this;
    }

    public function getTimestamp(): ?\DateTimeInterface
    {
        return $this->timestamp;
    }

    public function setTimestamp(\DateTimeInterface $timestamp): self
    {
        $this->timestamp = $timestamp;

        return $this;
    }

    public function getMd5(): ?string
    {
        return $this->md5;
    }

    public function setMd5(string $md5): self
    {
        $this->md5 = $md5;

        return $this;
    }


}
