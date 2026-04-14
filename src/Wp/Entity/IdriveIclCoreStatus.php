<?php

namespace App\Wp\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * IdriveIclCoreStatus
 *
 * @ORM\Table(name="idrive_icl_core_status", indexes={@ORM\Index(name="rid", columns={"rid"})})
 * @ORM\Entity
 */
class IdriveIclCoreStatus
{
    /**
     * @var int
     *
     * @ORM\Column(name="id", type="bigint", nullable=false)
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="IDENTITY")
     */
    private $id;

    /**
     * @var int
     *
     * @ORM\Column(name="rid", type="bigint", nullable=false)
     */
    private $rid;

    /**
     * @var string
     *
     * @ORM\Column(name="module", type="string", length=16, nullable=false)
     */
    private $module;

    /**
     * @var string
     *
     * @ORM\Column(name="origin", type="string", length=64, nullable=false)
     */
    private $origin;

    /**
     * @var string
     *
     * @ORM\Column(name="target", type="string", length=64, nullable=false)
     */
    private $target;

    /**
     * @var int
     *
     * @ORM\Column(name="status", type="smallint", nullable=false)
     */
    private $status;

    /**
     * @var int
     *
     * @ORM\Column(name="tp_revision", type="integer", nullable=false, options={"default"="1"})
     */
    private $tpRevision = 1;

    /**
     * @var string|null
     *
     * @ORM\Column(name="ts_status", type="text", length=65535, nullable=true)
     */
    private $tsStatus;

    public function getId(): ?string
    {
        return $this->id;
    }

    public function getRid(): ?string
    {
        return $this->rid;
    }

    public function setRid(string $rid): self
    {
        $this->rid = $rid;

        return $this;
    }

    public function getModule(): ?string
    {
        return $this->module;
    }

    public function setModule(string $module): self
    {
        $this->module = $module;

        return $this;
    }

    public function getOrigin(): ?string
    {
        return $this->origin;
    }

    public function setOrigin(string $origin): self
    {
        $this->origin = $origin;

        return $this;
    }

    public function getTarget(): ?string
    {
        return $this->target;
    }

    public function setTarget(string $target): self
    {
        $this->target = $target;

        return $this;
    }

    public function getStatus(): ?int
    {
        return $this->status;
    }

    public function setStatus(int $status): self
    {
        $this->status = $status;

        return $this;
    }

    public function getTpRevision(): ?int
    {
        return $this->tpRevision;
    }

    public function setTpRevision(int $tpRevision): self
    {
        $this->tpRevision = $tpRevision;

        return $this;
    }

    public function getTsStatus(): ?string
    {
        return $this->tsStatus;
    }

    public function setTsStatus(?string $tsStatus): self
    {
        $this->tsStatus = $tsStatus;

        return $this;
    }


}
