<?php

namespace App\Wp\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * IdriveIclFlags
 *
 * @ORM\Table(name="idrive_icl_flags", uniqueConstraints={@ORM\UniqueConstraint(name="lang_code", columns={"lang_code"})})
 * @ORM\Entity
 */
class IdriveIclFlags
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
     * @ORM\Column(name="lang_code", type="string", length=10, nullable=false)
     */
    private $langCode;

    /**
     * @var string
     *
     * @ORM\Column(name="flag", type="string", length=32, nullable=false)
     */
    private $flag;

    /**
     * @var bool
     *
     * @ORM\Column(name="from_template", type="boolean", nullable=false)
     */
    private $fromTemplate = '0';

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getLangCode(): ?string
    {
        return $this->langCode;
    }

    public function setLangCode(string $langCode): self
    {
        $this->langCode = $langCode;

        return $this;
    }

    public function getFlag(): ?string
    {
        return $this->flag;
    }

    public function setFlag(string $flag): self
    {
        $this->flag = $flag;

        return $this;
    }

    public function getFromTemplate(): ?bool
    {
        return $this->fromTemplate;
    }

    public function setFromTemplate(bool $fromTemplate): self
    {
        $this->fromTemplate = $fromTemplate;

        return $this;
    }


}
