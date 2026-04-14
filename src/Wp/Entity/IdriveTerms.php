<?php

namespace App\Wp\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * IdriveTerms
 *
 * @ORM\Table(name="idrive_terms", indexes={@ORM\Index(name="name", columns={"name"}), @ORM\Index(name="slug", columns={"slug"})})
 * @ORM\Entity
 */
class IdriveTerms
{
    /**
     * @var int
     *
     * @ORM\Column(name="term_id", type="bigint", nullable=false, options={"unsigned"=true})
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="IDENTITY")
     */
    private $termId;

    /**
     * @var string
     *
     * @ORM\Column(name="name", type="string", length=200, nullable=false)
     */
    private $name = '';

    /**
     * @var string
     *
     * @ORM\Column(name="slug", type="string", length=200, nullable=false)
     */
    private $slug = '';

    /**
     * @var int
     *
     * @ORM\Column(name="term_group", type="bigint", nullable=false)
     */
    private $termGroup = '0';

    public function getTermId(): ?string
    {
        return $this->termId;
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

    public function getSlug(): ?string
    {
        return $this->slug;
    }

    public function setSlug(string $slug): self
    {
        $this->slug = $slug;

        return $this;
    }

    public function getTermGroup(): ?string
    {
        return $this->termGroup;
    }

    public function setTermGroup(string $termGroup): self
    {
        $this->termGroup = $termGroup;

        return $this;
    }


}
