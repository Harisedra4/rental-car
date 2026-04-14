<?php

namespace App\Wp\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * IdriveIclLinksPostToTerm
 *
 * @ORM\Table(name="idrive_icl_links_post_to_term", indexes={@ORM\Index(name="id_to", columns={"id_to"})})
 * @ORM\Entity
 */
class IdriveIclLinksPostToTerm
{
    /**
     * @var int
     *
     * @ORM\Column(name="id_from", type="bigint", nullable=false, options={"unsigned"=true})
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="NONE")
     */
    private $idFrom;

    /**
     * @var int
     *
     * @ORM\Column(name="id_to", type="bigint", nullable=false, options={"unsigned"=true})
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="NONE")
     */
    private $idTo;

    public function getIdFrom(): ?string
    {
        return $this->idFrom;
    }

    public function getIdTo(): ?string
    {
        return $this->idTo;
    }


}
