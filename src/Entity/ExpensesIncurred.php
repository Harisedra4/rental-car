<?php

namespace App\Entity;

use App\Repository\ExpensesIncurredRepository;
use Doctrine\ORM\Mapping as ORM;
use App\Entity\User\User;


/**
 * @ORM\Entity(repositoryClass=ExpensesIncurredRepository::class)
 */
class ExpensesIncurred
{
    /**
     * @ORM\Id
     * @ORM\GeneratedValue
     * @ORM\Column(type="integer")
     */
    private $id;

      /**
     * @ORM\Column(type="string", length=255)
     */
    private $bookingRef;

    /**
     * @ORM\Column(type="datetime", nullable=true)
     */
    private $transactionDate;

    /**
     * @ORM\Column(type="string", length=255, nullable=true)
     */
    private $description;

   /**
    * @ORM\Column(type="decimal", precision=10, scale=2)
    */
    private $amount;

      /**
     * @ORM\ManyToOne(targetEntity=User::class, inversedBy="expensesIncurred")
     * @ORM\JoinColumn(nullable=false)
     */
    private $assignedRep;

    public function getId(): ?int
    {
        return $this->id;
    }
    public function getBookingRef(): ?string
    {
        return $this->bookingRef;
    }
    public function setBookingRef(string $bookingRef): self
    {
        $this->bookingRef = $bookingRef;
        return $this;
    }

    public function getTransactionDate(): ?\DateTimeInterface
    {
        return $this->transactionDate;
    }

    public function setTransactionDate(?\DateTimeInterface $transactionDate): self
    {
        $this->transactionDate = $transactionDate;

        return $this;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(?string $description): self
    {
        $this->description = $description;

        return $this;
    }

    public function getAmount(): ?float
    {
        return $this->amount;
    }

    public function setAmount(?float $amount): self
    {
        $this->amount = $amount;

        return $this;
    }
    public function getAssignedRep():user {
        return $this->assignedRep;
    }
    public function setAssignedRep(user $assignedRep): self
    {
        $this->assignedRep = $assignedRep;
        return $this;
    }
}
