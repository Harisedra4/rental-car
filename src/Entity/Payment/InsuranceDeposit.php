<?php

namespace App\Entity\Payment;

use App\Repository\Payment\InsuranceDepositRepository;
use Doctrine\ORM\Mapping as ORM;

/**
 * @ORM\Entity(repositoryClass=InsuranceDepositRepository::class)
 */
class InsuranceDeposit
{
    /**
     * @ORM\Id
     * @ORM\GeneratedValue
     * @ORM\Column(type="integer")
     */
    private $id;

    /**
     * @ORM\Column(type="boolean", nullable=true)
     */
    private $isClaimed;

    /**
     * @ORM\Column(type="decimal", precision=10, scale=2, nullable=true)
     */
    private $claimedAmount;
    /**
     * @ORM\Column(type="string", nullable=true)
     */
    private $paymentMethod;


    /**
     * @ORM\Column(type="decimal", precision=10, scale=2, nullable=true)
     */
    private $preAuthorisedAmmount;

    /**
     * @ORM\Column(type="decimal", precision=10, scale=2, nullable=true)
     */
    private $releasedAmount;



    /**
     * @ORM\Column(type="string", length=255, unique=true)
     */
    private $bookingRef;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getIsClaimed(): ?bool
    {
        return $this->isClaimed;
    }

    public function setIsClaimed(?bool $isClaimed): self
    {
        $this->isClaimed = $isClaimed;

        return $this;
    }

    public function getClaimedAmount(): ?string
    {
        return $this->claimedAmount;
    }

    public function setClaimedAmount($claimedAmount): self
    {
        $this->claimedAmount = $claimedAmount;

        return $this;
    }
    public function getPaymentMethod(): ?string
    {
        return $this->paymentMethod;
    }
    public function setPaymentMethod($paymentMethod): self
    {
        $this->paymentMethod = $paymentMethod;
        return $this;
    }


    public function getPreAuthorisedAmmount(): ?string
    {
        return $this->preAuthorisedAmmount;
    }

    public function setPreAuthorisedAmmount($preAuthorisedAmmount): self
    {
        $this->preAuthorisedAmmount = $preAuthorisedAmmount;

        return $this;
    }

    public function getReleasedAmount(): ?string
    {
        return $this->releasedAmount;
    }

    public function setReleasedAmount($releasedAmount): self
    {
        $this->releasedAmount = $releasedAmount;

        return $this;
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
}
