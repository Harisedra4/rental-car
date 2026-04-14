<?php

namespace App\Wp\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * IdriveIclNode
 *
 * @ORM\Table(name="idrive_icl_node")
 * @ORM\Entity
 */
class IdriveIclNode
{
    /**
     * @var int
     *
     * @ORM\Column(name="nid", type="bigint", nullable=false)
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="IDENTITY")
     */
    private $nid;

    /**
     * @var string
     *
     * @ORM\Column(name="md5", type="string", length=32, nullable=false)
     */
    private $md5;

    /**
     * @var bool
     *
     * @ORM\Column(name="links_fixed", type="boolean", nullable=false)
     */
    private $linksFixed = '0';

    public function getNid(): ?string
    {
        return $this->nid;
    }

    public function getMd5(): ?string
    {
        return $this->md5;
    }

    public function setMd5(string $md5): self
    {
        $this->md5 = $md5;

        return $this;
    }

    public function getLinksFixed(): ?bool
    {
        return $this->linksFixed;
    }

    public function setLinksFixed(bool $linksFixed): self
    {
        $this->linksFixed = $linksFixed;

        return $this;
    }


}
