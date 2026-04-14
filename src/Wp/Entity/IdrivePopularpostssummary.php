<?php

namespace App\Wp\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * IdrivePopularpostssummary
 *
 * @ORM\Table(name="idrive_popularpostssummary", indexes={@ORM\Index(name="postid", columns={"postid"}), @ORM\Index(name="view_date", columns={"view_date"}), @ORM\Index(name="view_datetime", columns={"view_datetime"})})
 * @ORM\Entity
 */
class IdrivePopularpostssummary
{
    /**
     * @var int
     *
     * @ORM\Column(name="ID", type="bigint", nullable=false)
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="IDENTITY")
     */
    private $id;

    /**
     * @var int
     *
     * @ORM\Column(name="postid", type="bigint", nullable=false)
     */
    private $postid;

    /**
     * @var int
     *
     * @ORM\Column(name="pageviews", type="bigint", nullable=false, options={"default"="1"})
     */
    private $pageviews = '1';

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="view_date", type="date", nullable=false)
     */
    private $viewDate;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="view_datetime", type="datetime", nullable=false)
     */
    private $viewDatetime;

    public function getId(): ?string
    {
        return $this->id;
    }

    public function getPostid(): ?string
    {
        return $this->postid;
    }

    public function setPostid(string $postid): self
    {
        $this->postid = $postid;

        return $this;
    }

    public function getPageviews(): ?string
    {
        return $this->pageviews;
    }

    public function setPageviews(string $pageviews): self
    {
        $this->pageviews = $pageviews;

        return $this;
    }

    public function getViewDate(): ?\DateTimeInterface
    {
        return $this->viewDate;
    }

    public function setViewDate(\DateTimeInterface $viewDate): self
    {
        $this->viewDate = $viewDate;

        return $this;
    }

    public function getViewDatetime(): ?\DateTimeInterface
    {
        return $this->viewDatetime;
    }

    public function setViewDatetime(\DateTimeInterface $viewDatetime): self
    {
        $this->viewDatetime = $viewDatetime;

        return $this;
    }


}
