<?php

namespace App\Wp\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * IdriveIclStringUrls
 *
 * @ORM\Table(name="idrive_icl_string_urls", uniqueConstraints={@ORM\UniqueConstraint(name="string_string_lang_url", columns={"language", "url"})})
 * @ORM\Entity
 */
class IdriveIclStringUrls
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
     * @var string|null
     *
     * @ORM\Column(name="language", type="string", length=7, nullable=true)
     */
    private $language;

    /**
     * @var string|null
     *
     * @ORM\Column(name="url", type="string", length=255, nullable=true)
     */
    private $url;

    public function getId(): ?string
    {
        return $this->id;
    }

    public function getLanguage(): ?string
    {
        return $this->language;
    }

    public function setLanguage(?string $language): self
    {
        $this->language = $language;

        return $this;
    }

    public function getUrl(): ?string
    {
        return $this->url;
    }

    public function setUrl(?string $url): self
    {
        $this->url = $url;

        return $this;
    }


}
