<?php

namespace App\Wp\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * IdriveIclTranslationBatches
 *
 * @ORM\Table(name="idrive_icl_translation_batches")
 * @ORM\Entity
 */
class IdriveIclTranslationBatches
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
     * @ORM\Column(name="batch_name", type="text", length=65535, nullable=false)
     */
    private $batchName;

    /**
     * @var int|null
     *
     * @ORM\Column(name="tp_id", type="integer", nullable=true)
     */
    private $tpId;

    /**
     * @var string|null
     *
     * @ORM\Column(name="ts_url", type="text", length=65535, nullable=true)
     */
    private $tsUrl;

    /**
     * @var \DateTime|null
     *
     * @ORM\Column(name="last_update", type="datetime", nullable=true)
     */
    private $lastUpdate;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getBatchName(): ?string
    {
        return $this->batchName;
    }

    public function setBatchName(string $batchName): self
    {
        $this->batchName = $batchName;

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

    public function getTsUrl(): ?string
    {
        return $this->tsUrl;
    }

    public function setTsUrl(?string $tsUrl): self
    {
        $this->tsUrl = $tsUrl;

        return $this;
    }

    public function getLastUpdate(): ?\DateTimeInterface
    {
        return $this->lastUpdate;
    }

    public function setLastUpdate(?\DateTimeInterface $lastUpdate): self
    {
        $this->lastUpdate = $lastUpdate;

        return $this;
    }


}
