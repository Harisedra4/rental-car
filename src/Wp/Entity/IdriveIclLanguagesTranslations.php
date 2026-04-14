<?php

namespace App\Wp\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * IdriveIclLanguagesTranslations
 *
 * @ORM\Table(name="idrive_icl_languages_translations", uniqueConstraints={@ORM\UniqueConstraint(name="language_code", columns={"language_code", "display_language_code"})})
 * @ORM\Entity
 */
class IdriveIclLanguagesTranslations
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
     * @ORM\Column(name="language_code", type="string", length=7, nullable=false)
     */
    private $languageCode;

    /**
     * @var string
     *
     * @ORM\Column(name="display_language_code", type="string", length=7, nullable=false)
     */
    private $displayLanguageCode;

    /**
     * @var string
     *
     * @ORM\Column(name="name", type="string", length=255, nullable=false)
     */
    private $name;

    public function getId(): ?int
    {
        return $this->id;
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

    public function getDisplayLanguageCode(): ?string
    {
        return $this->displayLanguageCode;
    }

    public function setDisplayLanguageCode(string $displayLanguageCode): self
    {
        $this->displayLanguageCode = $displayLanguageCode;

        return $this;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(string $name): self
    {
        $this->name = $name;

        return $this;
    }


}
