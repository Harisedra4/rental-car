<?php

namespace App\Wp\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * IdriveCarRentalCustomers
 *
 * @ORM\Table(name="idrive_car_rental_customers", indexes={@ORM\Index(name="blog_id", columns={"blog_id"}), @ORM\Index(name="email", columns={"email"}), @ORM\Index(name="last_visit_timestamp", columns={"last_visit_timestamp"}), @ORM\Index(name="registration_timestamp", columns={"registration_timestamp"})})
 * @ORM\Entity
 */
class IdriveCarRentalCustomers
{
    /**
     * @var int
     *
     * @ORM\Column(name="customer_id", type="integer", nullable=false, options={"unsigned"=true})
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="IDENTITY")
     */
    private $customerId;

    /**
     * @var string
     *
     * @ORM\Column(name="title", type="string", length=16, nullable=false)
     */
    private $title;

    /**
     * @var string
     *
     * @ORM\Column(name="first_name", type="string", length=64, nullable=false)
     */
    private $firstName;

    /**
     * @var string
     *
     * @ORM\Column(name="last_name", type="string", length=64, nullable=false)
     */
    private $lastName;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="birthdate", type="date", nullable=false, options={"default"="0000-00-00"})
     */
    private $birthdate = '0000-00-00';

    /**
     * @var string
     *
     * @ORM\Column(name="street_address", type="string", length=255, nullable=false)
     */
    private $streetAddress;

    /**
     * @var string
     *
     * @ORM\Column(name="city", type="string", length=64, nullable=false)
     */
    private $city;

    /**
     * @var string
     *
     * @ORM\Column(name="state", type="string", length=128, nullable=false)
     */
    private $state;

    /**
     * @var string
     *
     * @ORM\Column(name="zip_code", type="string", length=64, nullable=false)
     */
    private $zipCode;

    /**
     * @var string
     *
     * @ORM\Column(name="country", type="string", length=64, nullable=false)
     */
    private $country;

    /**
     * @var string
     *
     * @ORM\Column(name="phone", type="string", length=64, nullable=false)
     */
    private $phone;

    /**
     * @var string
     *
     * @ORM\Column(name="email", type="string", length=128, nullable=false)
     */
    private $email;

    /**
     * @var string
     *
     * @ORM\Column(name="comments", type="text", length=65535, nullable=false)
     */
    private $comments;

    /**
     * @var string
     *
     * @ORM\Column(name="ip", type="string", length=32, nullable=false)
     */
    private $ip;

    /**
     * @var bool
     *
     * @ORM\Column(name="existing_customer", type="boolean", nullable=false)
     */
    private $existingCustomer = '0';

    /**
     * @var int
     *
     * @ORM\Column(name="registration_timestamp", type="integer", nullable=false, options={"unsigned"=true})
     */
    private $registrationTimestamp = '0';

    /**
     * @var int
     *
     * @ORM\Column(name="last_visit_timestamp", type="integer", nullable=false, options={"unsigned"=true})
     */
    private $lastVisitTimestamp = '0';

    /**
     * @var int
     *
     * @ORM\Column(name="blog_id", type="integer", nullable=false, options={"unsigned"=true})
     */
    private $blogId = '0';

    public function getCustomerId(): ?int
    {
        return $this->customerId;
    }

    public function getTitle(): ?string
    {
        return $this->title;
    }

    public function setTitle(string $title): self
    {
        $this->title = $title;

        return $this;
    }

    public function getFirstName(): ?string
    {
        return $this->firstName;
    }

    public function setFirstName(string $firstName): self
    {
        $this->firstName = $firstName;

        return $this;
    }

    public function getLastName(): ?string
    {
        return $this->lastName;
    }

    public function setLastName(string $lastName): self
    {
        $this->lastName = $lastName;

        return $this;
    }

    public function getBirthdate(): ?\DateTimeInterface
    {
        return $this->birthdate;
    }

    public function setBirthdate(\DateTimeInterface $birthdate): self
    {
        $this->birthdate = $birthdate;

        return $this;
    }

    public function getStreetAddress(): ?string
    {
        return $this->streetAddress;
    }

    public function setStreetAddress(string $streetAddress): self
    {
        $this->streetAddress = $streetAddress;

        return $this;
    }

    public function getCity(): ?string
    {
        return $this->city;
    }

    public function setCity(string $city): self
    {
        $this->city = $city;

        return $this;
    }

    public function getState(): ?string
    {
        return $this->state;
    }

    public function setState(string $state): self
    {
        $this->state = $state;

        return $this;
    }

    public function getZipCode(): ?string
    {
        return $this->zipCode;
    }

    public function setZipCode(string $zipCode): self
    {
        $this->zipCode = $zipCode;

        return $this;
    }

    public function getCountry(): ?string
    {
        return $this->country;
    }

    public function setCountry(string $country): self
    {
        $this->country = $country;

        return $this;
    }

    public function getPhone(): ?string
    {
        return $this->phone;
    }

    public function setPhone(string $phone): self
    {
        $this->phone = $phone;

        return $this;
    }

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function setEmail(string $email): self
    {
        $this->email = $email;

        return $this;
    }

    public function getComments(): ?string
    {
        return $this->comments;
    }

    public function setComments(string $comments): self
    {
        $this->comments = $comments;

        return $this;
    }

    public function getIp(): ?string
    {
        return $this->ip;
    }

    public function setIp(string $ip): self
    {
        $this->ip = $ip;

        return $this;
    }

    public function getExistingCustomer(): ?bool
    {
        return $this->existingCustomer;
    }

    public function setExistingCustomer(bool $existingCustomer): self
    {
        $this->existingCustomer = $existingCustomer;

        return $this;
    }

    public function getRegistrationTimestamp(): ?int
    {
        return $this->registrationTimestamp;
    }

    public function setRegistrationTimestamp(int $registrationTimestamp): self
    {
        $this->registrationTimestamp = $registrationTimestamp;

        return $this;
    }

    public function getLastVisitTimestamp(): ?int
    {
        return $this->lastVisitTimestamp;
    }

    public function setLastVisitTimestamp(int $lastVisitTimestamp): self
    {
        $this->lastVisitTimestamp = $lastVisitTimestamp;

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

    public function getEncodedId(): string
    {
        return base64_encode($this->getCustomerId());
    }

}
