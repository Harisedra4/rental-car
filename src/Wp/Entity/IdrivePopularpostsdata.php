<?php

namespace App\Wp\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * IdrivePopularpostsdata
 *
 * @ORM\Table(name="idrive_popularpostsdata")
 * @ORM\Entity
 */
class IdrivePopularpostsdata
{
    /**
     * @var int
     *
     * @ORM\Column(name="postid", type="bigint", nullable=false)
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="IDENTITY")
     */
    private $postid;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="day", type="datetime", nullable=false)
     */
    private $day;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="last_viewed", type="datetime", nullable=false)
     */
    private $lastViewed;

    /**
     * @var int|null
     *
     * @ORM\Column(name="pageviews", type="bigint", nullable=true, options={"default"="1"})
     */
    private $pageviews = '1';

    public function getPostid(): ?string
    {
        return $this->postid;
    }

    public function getDay(): ?\DateTimeInterface
    {
        return $this->day;
    }

    public function setDay(\DateTimeInterface $day): self
    {
        $this->day = $day;

        return $this;
    }

    public function getLastViewed(): ?\DateTimeInterface
    {
        return $this->lastViewed;
    }

    public function setLastViewed(\DateTimeInterface $lastViewed): self
    {
        $this->lastViewed = $lastViewed;

        return $this;
    }

    public function getPageviews(): ?string
    {
        return $this->pageviews;
    }

    public function setPageviews(?string $pageviews): self
    {
        $this->pageviews = $pageviews;

        return $this;
    }


}
