<?php

namespace App\Wp\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * IdriveIclStringBatches
 *
 * @ORM\Table(name="idrive_icl_string_batches")
 * @ORM\Entity
 */
class IdriveIclStringBatches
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
     * @ORM\Column(name="batch_id", type="bigint", nullable=false, options={"unsigned"=true})
     */
    private $batchId;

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

    public function getBatchId(): ?string
    {
        return $this->batchId;
    }

    public function setBatchId(string $batchId): self
    {
        $this->batchId = $batchId;

        return $this;
    }


}
