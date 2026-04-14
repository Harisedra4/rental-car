<?php

namespace App\Wp\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * IdriveIclTranslations
 *
 * @ORM\Table(name="idrive_icl_translations", uniqueConstraints={@ORM\UniqueConstraint(name="el_type_id", columns={"element_type", "element_id"}), @ORM\UniqueConstraint(name="trid_lang", columns={"trid", "language_code"})}, indexes={@ORM\Index(name="id_type_language", columns={"element_id", "element_type", "language_code"}), @ORM\Index(name="trid", columns={"trid"})})
 * @ORM\Entity
 */
class IdriveIclTranslations
{
    /**
     * @var int
     *
     * @ORM\Column(name="translation_id", type="bigint", nullable=false)
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="IDENTITY")
     */
    private $translationId;

    /**
     * @var string
     *
     * @ORM\Column(name="element_type", type="string", length=60, nullable=false, options={"default"="post_post"})
     */
    private $elementType = 'post_post';

    /**
     * @var int|null
     *
     * @ORM\Column(name="element_id", type="bigint", nullable=true)
     */
    private $elementId;

    /**
     * @var int
     *
     * @ORM\Column(name="trid", type="bigint", nullable=false)
     */
    private $trid;

    /**
     * @var string
     *
     * @ORM\Column(name="language_code", type="string", length=7, nullable=false)
     */
    private $languageCode;

    /**
     * @var string|null
     *
     * @ORM\Column(name="source_language_code", type="string", length=7, nullable=true)
     */
    private $sourceLanguageCode;

    public function getTranslationId(): ?string
    {
        return $this->translationId;
    }

    public function getElementType(): ?string
    {
        return $this->elementType;
    }

    public function setElementType(string $elementType): self
    {
        $this->elementType = $elementType;

        return $this;
    }

    public function getElementId(): ?string
    {
        return $this->elementId;
    }

    public function setElementId(?string $elementId): self
    {
        $this->elementId = $elementId;

        return $this;
    }

    public function getTrid(): ?string
    {
        return $this->trid;
    }

    public function setTrid(string $trid): self
    {
        $this->trid = $trid;

        return $this;
    }

    public function getLanguageCode(): ?string
    {
        return $this->languageCode;
    }

    public function setLanguageCode(string $languageCode): self
    {
        $this->languageCode = $languageCode;

        return $this;
    }

    public function getSourceLanguageCode(): ?string
    {
        return $this->sourceLanguageCode;
    }

    public function setSourceLanguageCode(?string $sourceLanguageCode): self
    {
        $this->sourceLanguageCode = $sourceLanguageCode;

        return $this;
    }


}
