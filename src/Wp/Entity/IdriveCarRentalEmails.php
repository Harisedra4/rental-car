<?php

namespace App\Wp\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * IdriveCarRentalEmails
 *
 * @ORM\Table(name="idrive_car_rental_emails", indexes={@ORM\Index(name="blog_id", columns={"blog_id"}), @ORM\Index(name="email_type", columns={"email_type"})})
 * @ORM\Entity
 */
class IdriveCarRentalEmails
{
    /**
     * @var int
     *
     * @ORM\Column(name="email_id", type="integer", nullable=false, options={"unsigned"=true})
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="IDENTITY")
     */
    private $emailId;

    /**
     * @var bool
     *
     * @ORM\Column(name="email_type", type="boolean", nullable=false)
     */
    private $emailType = '0';

    /**
     * @var string
     *
     * @ORM\Column(name="email_subject", type="string", length=255, nullable=false)
     */
    private $emailSubject;

    /**
     * @var string
     *
     * @ORM\Column(name="email_body", type="text", length=0, nullable=false)
     */
    private $emailBody;

    /**
     * @var int
     *
     * @ORM\Column(name="blog_id", type="integer", nullable=false, options={"unsigned"=true})
     */
    private $blogId = '0';

    public function getEmailId(): ?int
    {
        return $this->emailId;
    }

    public function getEmailType(): ?bool
    {
        return $this->emailType;
    }

    public function setEmailType(bool $emailType): self
    {
        $this->emailType = $emailType;

        return $this;
    }

    public function getEmailSubject(): ?string
    {
        return $this->emailSubject;
    }

    public function setEmailSubject(string $emailSubject): self
    {
        $this->emailSubject = $emailSubject;

        return $this;
    }

    public function getEmailBody(): ?string
    {
        return $this->emailBody;
    }

    public function setEmailBody(string $emailBody): self
    {
        $this->emailBody = $emailBody;

        return $this;
    }

    public function getBlogId(): ?int
    {
        return $this->blogId;
    }

    public function setBlogId(int $blogId): self
    {
        $this->blogId = $blogId;

        return $this;
    }


}
