<?php

namespace App\Wp\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * IdriveIclLanguages
 *
 * @ORM\Table(name="idrive_icl_languages", uniqueConstraints={@ORM\UniqueConstraint(name="code", columns={"code"}), @ORM\UniqueConstraint(name="english_name", columns={"english_name"})})
 * @ORM\Entity
 */
class IdriveIclLanguages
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
     * @ORM\Column(name="code", type="string", length=7, nullable=false)
     */
    private $code;

    /**
     * @var string
     *
     * @ORM\Column(name="english_name", type="string", length=128, nullable=false)
     */
    private $englishName;

    /**
     * @var bool
     *
     * @ORM\Column(name="major", type="boolean", nullable=false)
     */
    private $major = '0';

    /**
     * @var bool
     *
     * @ORM\Column(name="active", type="boolean", nullable=false)
     */
    private $active;

    /**
     * @var string|null
     *
     * @ORM\Column(name="default_locale", type="string", length=35, nullable=true)
     */
    private $defaultLocale;

    /**
     * @var string|null
     *
     * @ORM\Column(name="tag", type="string", length=35, nullable=true)
     */
    private $tag;

    /**
     * @var bool
     *
     * @ORM\Column(name="encode_url", type="boolean", nullable=false)
     */
    private $encodeUrl = '0';

    /**
     * @var string|null
     *
     * @ORM\Column(name="country", type="string", length=10, nullable=true)
     */
    private $country;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getCode(): ?string
    {
        return $this->code;
    }

    public function setCode(string $code): self
    {
        $this->code = $code;

        return $this;
    }

    public function getEnglishName(): ?string
    {
        return $this->englishName;
    }

    public function setEnglishName(string $englishName): self
    {
        $this->englishName = $englishName;

        return $this;
    }

    public function getMajor(): ?bool
    {
        return $this->major;
    }

    public function setMajor(bool $major): self
    {
        $this->major = $major;

        return $this;
    }

    public function getActive(): ?bool
    {
        return $this->active;
    }

    public function setActive(bool $active): self
    {
        $this->active = $active;

        return $this;
    }

    public function getDefaultLocale(): ?string
    {
        return $this->defaultLocale;
    }

    public function setDefaultLocale(?string $defaultLocale): self
    {
        $this->defaultLocale = $defaultLocale;

        return $this;
    }

    public function getTag(): ?string
    {
        return $this->tag;
    }

    public function setTag(?string $tag): self
    {
        $this->tag = $tag;

        return $this;
    }

    public function getEncodeUrl(): ?bool
    {
        return $this->encodeUrl;
    }

    public function setEncodeUrl(bool $encodeUrl): self
    {
        $this->encodeUrl = $encodeUrl;

        return $this;
    }

    public function getCountry(): ?string
    {
        return $this->country;
    }

    public function setCountry(?string $country): self
    {
        $this->country = $country;

        return $this;
    }


}
