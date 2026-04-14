<?php

namespace App\Entity;

use App\Entity\User\User;
use App\Repository\IncidentRepository;
use Doctrine\ORM\Mapping as ORM;

/**
 * @ORM\Entity(repositoryClass=IncidentRepository::class)
 */
class Incident
{
    /**
     * @ORM\Id
     * @ORM\GeneratedValue
     * @ORM\Column(type="integer")
     */
    private $id;

    /**
     * @ORM\Column(type="string", length=255, nullable=true)
     */
    private $customerName;

    /**
     * @ORM\Column(type="string", length=255, nullable=true)
     */
    private $bookingRef;

    /**
     * @ORM\Column(type="string", length=255, nullable=true)
     */
    private $reason;

    /**
     * @ORM\Column(type="text", nullable=true)
     */
    private $signatureCustomer;

    /**
     * @ORM\Column(type="text", nullable=true)
     */
    private $signatureRepresentative;

    /**
     * @ORM\Column(type="string", nullable=true)
     */

    private $content;

   /**
     * @ORM\ManyToOne(targetEntity=User::class, inversedBy="Incidents")
     * @ORM\JoinColumn(nullable=false)
     */
    private $assignedRep;
    public function getId(): ?int
    {
        return $this->id;
    }

    public function getCustomerName(): ?string
    {
        return $this->customerName;
    }

    public function setCustomerName(?string $customerName): self
    {
        $this->customerName = $customerName;

        return $this;
    }

    public function getBookingRef(): ?string
    {
        return $this->bookingRef;
    }

    public function setBookingRef(?string $bookingRef): self
    {
        $this->bookingRef = $bookingRef;

        return $this;
    }

    public function getReason(): ?string
    {
        return $this->reason;
    }

    public function setReason(?string $reason): self
    {
        $this->reason = $reason;

        return $this;
    }

    public function getSignatureCustomer(): ?string
    {
        return $this->signatureCustomer;
    }

    public function setSignatureCustomer(?string $signatureCustomer): self
    {
        $this->signatureCustomer = $signatureCustomer;

        return $this;
    }

    public function getSignatureRepresentative(): ?string
    {
        return $this->signatureRepresentative;
    }

    public function setSignatureRepresentative(?string $signatureRepresentative): self
    {
        $this->signatureRepresentative = $signatureRepresentative;

        return $this;
    }

    public function getContent(): ?string
    {
        return $this->content;
    }

    public function setContent(?string $content): self
    {
        $this->content = $content;

        return $this;
    }
    public function getAssignedRep(): ?User
    {
        return $this->assignedRep;
    }
    public function setAssignedRep(?User $assignedRep): self
    {
        $this->assignedRep = $assignedRep;
        return $this;
    }
}
