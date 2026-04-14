<?php

namespace App\Wp\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * IdriveIclStringPositions
 *
 * @ORM\Table(name="idrive_icl_string_positions", indexes={@ORM\Index(name="string_id", columns={"string_id"})})
 * @ORM\Entity
 */
class IdriveIclStringPositions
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
     * @ORM\Column(name="string_id", type="bigint", nullable=false)
     */
    private $stringId;

    /**
     * @var bool|null
     *
     * @ORM\Column(name="kind", type="boolean", nullable=true)
     */
    private $kind;

    /**
     * @var string
     *
     * @ORM\Column(name="position_in_page", type="string", length=255, nullable=false)
     */
    private $positionInPage;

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

    public function getKind(): ?bool
    {
        return $this->kind;
    }

    public function setKind(?bool $kind): self
    {
        $this->kind = $kind;

        return $this;
    }

    public function getPositionInPage(): ?string
    {
        return $this->positionInPage;
    }

    public function setPositionInPage(string $positionInPage): self
    {
        $this->positionInPage = $positionInPage;

        return $this;
    }


}
