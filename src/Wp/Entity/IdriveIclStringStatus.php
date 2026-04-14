<?php

namespace App\Wp\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * IdriveIclStringStatus
 *
 * @ORM\Table(name="idrive_icl_string_status", indexes={@ORM\Index(name="string_translation_id", columns={"string_translation_id"})})
 * @ORM\Entity
 */
class IdriveIclStringStatus
{
    /**
     * @var int
     *
     * @ORM\Column(name="id", type="bigint", nullable=false, options={"unsigned"=true})
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="IDENTITY")
     */
    private $id;

    /**
     * @var int
     *
     * @ORM\Column(name="rid", type="bigint", nullable=false)
     */
    private $rid;

    /**
     * @var int
     *
     * @ORM\Column(name="string_translation_id", type="bigint", nullable=false)
     */
    private $stringTranslationId;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="timestamp", type="datetime", nullable=false, options={"default"="CURRENT_TIMESTAMP"})
     */
    private $timestamp = 'CURRENT_TIMESTAMP';

    /**
     * @var string
     *
     * @ORM\Column(name="md5", type="string", length=32, nullable=false)
     */
    private $md5;

    public function getId(): ?string
    {
        return $this->id;
    }

    public function getRid(): ?string
    {
        return $this->rid;
    }

    public function setRid(string $rid): self
    {
        $this->rid = $rid;

        return $this;
    }

    public function getStringTranslationId(): ?string
    {
        return $this->stringTranslationId;
    }

    public function setStringTranslationId(string $stringTranslationId): self
    {
        $this->stringTranslationId = $stringTranslationId;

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
