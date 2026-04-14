<?php

namespace App\Wp\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * IdriveIclTranslationStatus
 *
 * @ORM\Table(name="idrive_icl_translation_status", uniqueConstraints={@ORM\UniqueConstraint(name="translation_id", columns={"translation_id"})}, indexes={@ORM\Index(name="review_status", columns={"review_status"})})
 * @ORM\Entity
 */
class IdriveIclTranslationStatus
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
     * @ORM\Column(name="translation_id", type="bigint", nullable=false)
     */
    private $translationId;

    /**
     * @var bool
     *
     * @ORM\Column(name="status", type="boolean", nullable=false)
     */
    private $status;

    /**
     * @var int
     *
     * @ORM\Column(name="translator_id", type="bigint", nullable=false)
     */
    private $translatorId;

    /**
     * @var bool
     *
     * @ORM\Column(name="needs_update", type="boolean", nullable=false)
     */
    private $needsUpdate;

    /**
     * @var string
     *
     * @ORM\Column(name="md5", type="string", length=32, nullable=false)
     */
    private $md5;

    /**
     * @var string
     *
     * @ORM\Column(name="translation_service", type="string", length=16, nullable=false)
     */
    private $translationService;

    /**
     * @var int
     *
     * @ORM\Column(name="batch_id", type="integer", nullable=false)
     */
    private $batchId = '0';

    /**
     * @var string
     *
     * @ORM\Column(name="translation_package", type="text", length=0, nullable=false)
     */
    private $translationPackage;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="timestamp", type="datetime", nullable=false, options={"default"="CURRENT_TIMESTAMP"})
     */
    private $timestamp = 'CURRENT_TIMESTAMP';

    /**
     * @var bool
     *
     * @ORM\Column(name="links_fixed", type="boolean", nullable=false)
     */
    private $linksFixed = '0';

    /**
     * @var string|null
     *
     * @ORM\Column(name="_prevstate", type="text", length=0, nullable=true)
     */
    private $prevstate;

    /**
     * @var string|null
     *
     * @ORM\Column(name="uuid", type="string", length=36, nullable=true)
     */
    private $uuid;

    /**
     * @var int|null
     *
     * @ORM\Column(name="tp_id", type="integer", nullable=true)
     */
    private $tpId;

    /**
     * @var int
     *
     * @ORM\Column(name="tp_revision", type="integer", nullable=false, options={"default"="1"})
     */
    private $tpRevision = 1;

    /**
     * @var string|null
     *
     * @ORM\Column(name="ts_status", type="text", length=65535, nullable=true)
     */
    private $tsStatus;

    /**
     * @var string|null
     *
     * @ORM\Column(name="review_status", type="string", length=0, nullable=true)
     */
    private $reviewStatus;

    /**
     * @var int|null
     *
     * @ORM\Column(name="ate_comm_retry_count", type="integer", nullable=true, options={"unsigned"=true})
     */
    private $ateCommRetryCount = '0';

    public function getRid(): ?string
    {
        return $this->rid;
    }

    public function getTranslationId(): ?string
    {
        return $this->translationId;
    }

    public function setTranslationId(string $translationId): self
    {
        $this->translationId = $translationId;

        return $this;
    }

    public function getStatus(): ?bool
    {
        return $this->status;
    }

    public function setStatus(bool $status): self
    {
        $this->status = $status;

        return $this;
    }

    public function getTranslatorId(): ?string
    {
        return $this->translatorId;
    }

    public function setTranslatorId(string $translatorId): self
    {
        $this->translatorId = $translatorId;

        return $this;
    }

    public function getNeedsUpdate(): ?bool
    {
        return $this->needsUpdate;
    }

    public function setNeedsUpdate(bool $needsUpdate): self
    {
        $this->needsUpdate = $needsUpdate;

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

    public function getTranslationService(): ?string
    {
        return $this->translationService;
    }

    public function setTranslationService(string $translationService): self
    {
        $this->translationService = $translationService;

        return $this;
    }

    public function getBatchId(): ?int
    {
        return $this->batchId;
    }

    public function setBatchId(int $batchId): self
    {
        $this->batchId = $batchId;

        return $this;
    }

    public function getTranslationPackage(): ?string
    {
        return $this->translationPackage;
    }

    public function setTranslationPackage(string $translationPackage): self
    {
        $this->translationPackage = $translationPackage;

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

    public function getLinksFixed(): ?bool
    {
        return $this->linksFixed;
    }

    public function setLinksFixed(bool $linksFixed): self
    {
        $this->linksFixed = $linksFixed;

        return $this;
    }

    public function getPrevstate(): ?string
    {
        return $this->prevstate;
    }

    public function setPrevstate(?string $prevstate): self
    {
        $this->prevstate = $prevstate;

        return $this;
    }

    public function getUuid(): ?string
    {
        return $this->uuid;
    }

    public function setUuid(?string $uuid): self
    {
        $this->uuid = $uuid;

        return $this;
    }

    public function getTpId(): ?int
    {
        return $this->tpId;
    }

    public function setTpId(?int $tpId): self
    {
        $this->tpId = $tpId;

        return $this;
    }

    public function getTpRevision(): ?int
    {
        return $this->tpRevision;
    }

    public function setTpRevision(int $tpRevision): self
    {
        $this->tpRevision = $tpRevision;

        return $this;
    }

    public function getTsStatus(): ?string
    {
        return $this->tsStatus;
    }

    public function setTsStatus(?string $tsStatus): self
    {
        $this->tsStatus = $tsStatus;

        return $this;
    }

    public function getReviewStatus(): ?string
    {
        return $this->reviewStatus;
    }

    public function setReviewStatus(?string $reviewStatus): self
    {
        $this->reviewStatus = $reviewStatus;

        return $this;
    }

    public function getAteCommRetryCount(): ?int
    {
        return $this->ateCommRetryCount;
    }

    public function setAteCommRetryCount(?int $ateCommRetryCount): self
    {
        $this->ateCommRetryCount = $ateCommRetryCount;

        return $this;
    }


}
