<?php

namespace App\Entity\Vendor;

use App\Entity\Transaction\Transaction;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

/**
 * @ORM\Entity(repositoryClass="App\Repository\Vendor\VendorRepository")
 * @ORM\HasLifecycleCallbacks()
 */
class Vendor implements \JsonSerializable
{
    /**
     * @ORM\Id()
     * @ORM\GeneratedValue()
     * @ORM\Column(type="integer")
     */
    private $id;

    /**
     * @ORM\Column(type="string", length=255)
     */
    private $code;

    /**
     * @ORM\Column(type="string", length=255)
     */
    private $name;

    /**
     * @ORM\Column(type="text", nullable=true)
     */
    private $description;

    /**
     * @ORM\Column(type="string", length=255, nullable=true)
     */
    private $activity;

    /**
     * @ORM\Column(type="string", length=255, nullable=true)
     */
    private $region;

    /**
     * @ORM\Column(type="boolean")
     */
    private $isActivated;

    /**
     * @ORM\OneToMany(targetEntity="App\Entity\Transaction\Transaction", mappedBy="vendor", orphanRemoval=true)
     */
    private $transactions;

    /**
     * @ORM\Column(type="float")
     */
    private $discountPercentage;

    /**
     * @ORM\Column(type="string", length=255)
     */
    private $latitude;

    /**
     * @ORM\Column(type="string", length=255)
     */
    private $longitude;

    /**
     * @ORM\Column(type="string", length=255, nullable=true)
     */
    private $phone;

    /**
     * @ORM\Column(type="string", length=255, nullable=true)
     */
    private $address;

    /**
     * @ORM\Column(type="string", length=255, nullable=true)
     */
    private $openingHoursMonday;

    /**
     * @ORM\Column(type="string", length=255, nullable=true)
     */
    private $openingHoursTuesday;

    /**
     * @ORM\Column(type="string", length=255, nullable=true)
     */
    private $openingHoursWednesday;

    /**
     * @ORM\Column(type="string", length=255, nullable=true)
     */
    private $openingHoursThursday;

    /**
     * @ORM\Column(type="string", length=255, nullable=true)
     */
    private $openingHoursFriday;

    /**
     * @ORM\Column(type="string", length=255, nullable=true)
     */
    private $openingHoursSaturday;

    /**
     * @ORM\Column(type="string", length=255, nullable=true)
     */
    private $openingHoursSunday;

    /**
     * @ORM\Column(type="datetime")
     */
    private $createdAt;

    /**
     * @ORM\Column(type="datetime")
     */
    private $updatedAt;

    /**
     * @ORM\Column(type="string", length=255, nullable=true)
     */
    private $placeId;

    /**
     * @ORM\Column(type="string", length=255, nullable=true)
     */
    private $website;

    /**
     * @ORM\Column(type="string", length=255, nullable=true)
     */
    private $bookingUrl;

    public function __construct()
    {
        $this->transactions = new ArrayCollection();
        $this->isActivated = true;
        $this->discountPercentage = 0;
        $this->activities = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getCode(): ?string
    {
        return $this->code;
    }

    public function setCode(string $code): self
    {
        $this->code = $code;

        return $this;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(string $name): self
    {
        $this->name = $name;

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

    public function getActivity(): ?string
    {
        return $this->activity;
    }

    public function setActivity(?string $activity): self
    {
        $this->activity = $activity;

        return $this;
    }

    public function getRegion(): ?string
    {
        return $this->region;
    }

    public function setRegion(?string $region): self
    {
        $this->region = $region;

        return $this;
    }

    public function getIsActivated(): ?bool
    {
        return $this->isActivated;
    }

    public function setIsActivated(bool $isActivated): self
    {
        $this->isActivated = $isActivated;

        return $this;
    }

    public function isActive(): bool
    {
        return $this->getIsActivated();
    }

    public function getCreatedAt(): ?\DateTimeInterface
    {
        return $this->createdAt;
    }

    public function setCreatedAt(\DateTimeInterface $createdAt): self
    {
        $this->createdAt = $createdAt;

        return $this;
    }

    public function getUpdatedAt(): ?\DateTimeInterface
    {
        return $this->updatedAt;
    }

    public function setUpdatedAt(\DateTimeInterface $updatedAt): self
    {
        $this->updatedAt = $updatedAt;

        return $this;
    }

    /**
     * @return Collection|Transaction[]
     */
    public function getTransactions(): Collection
    {
        return $this->transactions;
    }

    public function addTransaction(Transaction $transaction): self
    {
        if (!$this->transactions->contains($transaction)) {
            $this->transactions[] = $transaction;
            $transaction->setVendor($this);
        }

        return $this;
    }

    public function removeTransaction(Transaction $transaction): self
    {
        if ($this->transactions->contains($transaction)) {
            $this->transactions->removeElement($transaction);
            // set the owning side to null (unless already changed)
            if ($transaction->getVendor() === $this) {
                $transaction->setVendor(null);
            }
        }

        return $this;
    }

    public function getDiscountPercentage(): ?float
    {
        return $this->discountPercentage;
    }

    public function setDiscountPercentage(float $discountPercentage): self
    {
        $this->discountPercentage = $discountPercentage;

        return $this;
    }

    public function getLatitude(): ?string
    {
        return $this->latitude;
    }

    public function setLatitude(string $latitude): self
    {
        $this->latitude = $latitude;

        return $this;
    }

    public function getLongitude(): ?string
    {
        return $this->longitude;
    }

    public function setLongitude(string $longitude): self
    {
        $this->longitude = $longitude;

        return $this;
    }

    public function getPhone(): ?string
    {
        return $this->phone;
    }

    public function setPhone(?string $phone): self
    {
        $this->phone = $phone;

        return $this;
    }

    public function getAddress(): ?string
    {
        return $this->address;
    }

    public function setAddress(?string $address): self
    {
        $this->address = $address;

        return $this;
    }

    public function getOpeningHoursMonday(): ?string
    {
        return $this->openingHoursMonday;
    }

    public function setOpeningHoursMonday(?string $openingHoursMonday): self
    {
        $this->openingHoursMonday = $openingHoursMonday;

        return $this;
    }

    public function getOpeningHoursTuesday(): ?string
    {
        return $this->openingHoursTuesday;
    }

    public function setOpeningHoursTuesday(?string $openingHoursTuesday): self
    {
        $this->openingHoursTuesday = $openingHoursTuesday;

        return $this;
    }

    public function getOpeningHoursWednesday(): ?string
    {
        return $this->openingHoursWednesday;
    }

    public function setOpeningHoursWednesday(?string $openingHoursWednesday): self
    {
        $this->openingHoursWednesday = $openingHoursWednesday;

        return $this;
    }

    public function getOpeningHoursThursday(): ?string
    {
        return $this->openingHoursThursday;
    }

    public function setOpeningHoursThursday(?string $openingHoursThursday): self
    {
        $this->openingHoursThursday = $openingHoursThursday;

        return $this;
    }

    public function getOpeningHoursFriday(): ?string
    {
        return $this->openingHoursFriday;
    }

    public function setOpeningHoursFriday(?string $openingHoursFriday): self
    {
        $this->openingHoursFriday = $openingHoursFriday;

        return $this;
    }

    public function getOpeningHoursSaturday(): ?string
    {
        return $this->openingHoursSaturday;
    }

    public function setOpeningHoursSaturday(?string $openingHoursSaturday): self
    {
        $this->openingHoursSaturday = $openingHoursSaturday;

        return $this;
    }

    public function getOpeningHoursSunday(): ?string
    {
        return $this->openingHoursSunday;
    }

    public function setOpeningHoursSunday(?string $openingHoursSunday): self
    {
        $this->openingHoursSunday = $openingHoursSunday;

        return $this;
    }

    /**
     * Gets triggered only on insert.
     *
     * @ORM\PrePersist
     */
    public function onPrePersist()
    {
        $this->createdAt = new \DateTime('now');
        $this->updatedAt = new \DateTime('now');
    }

    /**
     * Gets triggered every time on update.
     *
     * @ORM\PreUpdate
     */
    public function onPreUpdate()
    {
        $this->updatedAt = new \DateTime('now');
    }

    public function getPlaceId(): ?string
    {
        return $this->placeId;
    }

    public function setPlaceId(?string $placeId): self
    {
        $this->placeId = $placeId;

        return $this;
    }

    public function getWebsite(): ?string
    {
        return $this->website;
    }

    public function setWebsite(?string $website): self
    {
        $this->website = $website;

        return $this;
    }

    public function getBookingUrl(): ?string
    {
        return $this->bookingUrl;
    }

    public function setBookingUrl(?string $bookingUrl): self
    {
        $this->bookingUrl = $bookingUrl;

        return $this;
    }

    public function jsonSerialize(): array
    {
        return [
            'id' => $this->id ?? null,
            'name' => $this->name ?? null,
            'title' => $this->name ?? null,
            'description' => $this->description ?? null,
            'category' => $this->activity ?? null,
            'latitude' => $this->latitude ? (float) $this->latitude : null,
            'longitude' => $this->longitude ? (float) $this->longitude : null,
            'placeId' => $this->placeId ? $this->placeId : null,
            'phone' => $this->phone ?? null,
            'address' => $this->address ?? null,
            'website' => $this->website ?? null,
            'bookingUrl' => $this->bookingUrl ?? null,
            'openingHours' => [
                'monday' => $this->openingHoursMonday ?? null,
                'tuesday' => $this->openingHoursTuesday ?? null,
                'wednesday' => $this->openingHoursWednesday ?? null,
                'thursday' => $this->openingHoursThursday ?? null,
                'friday' => $this->openingHoursFriday ?? null,
                'saturday' => $this->openingHoursSaturday ?? null,
                'sunday' => $this->openingHoursSunday ?? null,
            ]
        ];
    }
}
