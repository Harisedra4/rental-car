<?php

namespace App\Wp\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * IdriveIclReminders
 *
 * @ORM\Table(name="idrive_icl_reminders")
 * @ORM\Entity
 */
class IdriveIclReminders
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
     * @var string
     *
     * @ORM\Column(name="message", type="text", length=65535, nullable=false)
     */
    private $message;

    /**
     * @var string
     *
     * @ORM\Column(name="url", type="text", length=65535, nullable=false)
     */
    private $url;

    /**
     * @var bool
     *
     * @ORM\Column(name="can_delete", type="boolean", nullable=false)
     */
    private $canDelete;

    /**
     * @var bool
     *
     * @ORM\Column(name="show", type="boolean", nullable=false)
     */
    private $show;

    public function getId(): ?string
    {
        return $this->id;
    }

    public function getMessage(): ?string
    {
        return $this->message;
    }

    public function setMessage(string $message): self
    {
        $this->message = $message;

        return $this;
    }

    public function getUrl(): ?string
    {
        return $this->url;
    }

    public function setUrl(string $url): self
    {
        $this->url = $url;

        return $this;
    }

    public function getCanDelete(): ?bool
    {
        return $this->canDelete;
    }

    public function setCanDelete(bool $canDelete): self
    {
        $this->canDelete = $canDelete;

        return $this;
    }

    public function getShow(): ?bool
    {
        return $this->show;
    }

    public function setShow(bool $show): self
    {
        $this->show = $show;

        return $this;
    }


}
