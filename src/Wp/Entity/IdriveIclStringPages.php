<?php

namespace App\Wp\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * IdriveIclStringPages
 *
 * @ORM\Table(name="idrive_icl_string_pages", indexes={@ORM\Index(name="string_id", columns={"string_id"}), @ORM\Index(name="string_to_url_id", columns={"url_id"})})
 * @ORM\Entity
 */
class IdriveIclStringPages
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
     * @var int
     *
     * @ORM\Column(name="url_id", type="bigint", nullable=false, options={"unsigned"=true})
     */
    private $urlId;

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

    public function getUrlId(): ?string
    {
        return $this->urlId;
    }

    public function setUrlId(string $urlId): self
    {
        $this->urlId = $urlId;

        return $this;
    }


}
