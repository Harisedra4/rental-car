<?php

namespace App\Wp\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * IdriveIclMessageStatus
 *
 * @ORM\Table(name="idrive_icl_message_status", uniqueConstraints={@ORM\UniqueConstraint(name="rid", columns={"rid"})}, indexes={@ORM\Index(name="object_id", columns={"object_id"})})
 * @ORM\Entity
 */
class IdriveIclMessageStatus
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
     * @ORM\Column(name="rid", type="bigint", nullable=false, options={"unsigned"=true})
     */
    private $rid;

    /**
     * @var int
     *
     * @ORM\Column(name="object_id", type="bigint", nullable=false, options={"unsigned"=true})
     */
    private $objectId;

    /**
     * @var string
     *
     * @ORM\Column(name="from_language", type="string", length=10, nullable=false)
     */
    private $fromLanguage;

    /**
     * @var string
     *
     * @ORM\Column(name="to_language", type="string", length=10, nullable=false)
     */
    private $toLanguage;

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

    /**
     * @var string
     *
     * @ORM\Column(name="object_type", type="string", length=64, nullable=false)
     */
    private $objectType;

    /**
     * @var int
     *
     * @ORM\Column(name="status", type="smallint", nullable=false)
     */
    private $status;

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

    public function getObjectId(): ?string
    {
        return $this->objectId;
    }

    public function setObjectId(string $objectId): self
    {
        $this->objectId = $objectId;

        return $this;
    }

    public function getFromLanguage(): ?string
    {
        return $this->fromLanguage;
    }

    public function setFromLanguage(string $fromLanguage): self
    {
        $this->fromLanguage = $fromLanguage;

        return $this;
    }

    public function getToLanguage(): ?string
    {
        return $this->toLanguage;
    }

    public function setToLanguage(string $toLanguage): self
    {
        $this->toLanguage = $toLanguage;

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

    public function getObjectType(): ?string
    {
        return $this->objectType;
    }

    public function setObjectType(string $objectType): self
    {
        $this->objectType = $objectType;

        return $this;
    }

    public function getStatus(): ?int
    {
        return $this->status;
    }

    public function setStatus(int $status): self
    {
        $this->status = $status;

        return $this;
    }


}
