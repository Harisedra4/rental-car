<?php

namespace App\Wp\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * IdriveIclStringTranslations
 *
 * @ORM\Table(name="idrive_icl_string_translations", uniqueConstraints={@ORM\UniqueConstraint(name="string_language", columns={"string_id", "language"})}, indexes={@ORM\Index(name="status", columns={"status"})})
 * @ORM\Entity
 */
class IdriveIclStringTranslations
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
     * @ORM\Column(name="string_id", type="bigint", nullable=false, options={"unsigned"=true})
     */
    private $stringId;

    /**
     * @var string
     *
     * @ORM\Column(name="language", type="string", length=10, nullable=false)
     */
    private $language;

    /**
     * @var bool
     *
     * @ORM\Column(name="status", type="boolean", nullable=false)
     */
    private $status;

    /**
     * @var string|null
     *
     * @ORM\Column(name="value", type="text", length=0, nullable=true)
     */
    private $value;

    /**
     * @var string|null
     *
     * @ORM\Column(name="mo_string", type="text", length=0, nullable=true)
     */
    private $moString;

    /**
     * @var int|null
     *
     * @ORM\Column(name="translator_id", type="bigint", nullable=true, options={"unsigned"=true})
     */
    private $translatorId;

    /**
     * @var string
     *
     * @ORM\Column(name="translation_service", type="string", length=16, nullable=false)
     */
    private $translationService = '';

    /**
     * @var int
     *
     * @ORM\Column(name="batch_id", type="integer", nullable=false)
     */
    private $batchId = '0';

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="translation_date", type="datetime", nullable=false, options={"default"="CURRENT_TIMESTAMP"})
     */
    private $translationDate = 'CURRENT_TIMESTAMP';

    public function getId(): ?string
    {
        return $this->id;
    }

    public function getStringId(): ?string
    {
        return $this->stringId;
    }

    public function setStringId(string $stringId): self
    {
        $this->stringId = $stringId;

        return $this;
    }

    public function getLanguage(): ?string
    {
        return $this->language;
    }

    public function setLanguage(string $language): self
    {
        $this->language = $language;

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

    public function getValue(): ?string
    {
        return $this->value;
    }

    public function setValue(?string $value): self
    {
        $this->value = $value;

        return $this;
    }

    public function getMoString(): ?string
    {
        return $this->moString;
    }

    public function setMoString(?string $moString): self
    {
        $this->moString = $moString;

        return $this;
    }

    public function getTranslatorId(): ?string
    {
        return $this->translatorId;
    }

    public function setTranslatorId(?string $translatorId): self
    {
        $this->translatorId = $translatorId;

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

    public function getTranslationDate(): ?\DateTimeInterface
    {
        return $this->translationDate;
    }

    public function setTranslationDate(\DateTimeInterface $translationDate): self
    {
        $this->translationDate = $translationDate;

        return $this;
    }


}
