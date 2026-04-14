<?php

namespace App\Entity\Vehicle;

use App\Entity\User\User;
use Vich\UploaderBundle\Mapping\Annotation as Vich;
use App\Entity\Interfacable\TimeTraceableInterface;
use App\Entity\Traitable\TimeTraceableTrait;
use App\Repository\Vehicle\BusinessLeadRepository;
use DateTime;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\HttpFoundation\File\File;
use Symfony\Component\Security\Core\User\UserInterface;

/**
 * @ORM\Entity(repositoryClass=BusinessLeadRepository::class)
 * @ORM\HasLifecycleCallbacks()
 * @Vich\Uploadable()
 */
class BusinessLead implements TimeTraceableInterface, UserInterface
{
    use TimeTraceableTrait;

    /**
     * @ORM\Id
     * @ORM\GeneratedValue
     * @ORM\Column(type="integer")
     */
    private $id;

    /**
     * @ORM\Column(type="string", length=255)
     */
    private $name;

    /**
     * @ORM\OneToMany(targetEntity=Vehicle::class, mappedBy="businessLead")
     */
    private $vehicles;

    /**
     * @ORM\Column(type="string", length=255, nullable=true)
     */
    private $companyRepresentative;

    /**
     * @ORM\Column(type="string", length=255, nullable=true)
     */
    private $businessAddress;

    /**
     * @ORM\Column(type="string", length=255, nullable=true)
     */
    private $phone;

    /**
     * @ORM\Column(type="string", length=255, nullable=true)
     */
    private $email;

    /**
     * @ORM\Column(type="string", length=255, nullable=true)
     */
    private $brn;

    /**
     * @var File|null
     * @Vich\UploadableField(mapping="suppliers", fileNameProperty="brn")
     *
     */
    private $brnFile = null;

    /**
     * @ORM\ManyToMany(targetEntity=User::class, mappedBy="businessLeads")
     */
    private $representatives;

    /**
     * @ORM\Column(type="string", length=255, nullable=true)
     */
    private $password;

    public function __construct()
    {
        $this->vehicles = new ArrayCollection();
        $this->representatives = new ArrayCollection();
    }

    public function __toString()
    {
        return $this->getName();
    }

    public function getId(): ?int
    {
        return $this->id;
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


    /**
     * @return Collection<int, Vehicle>
     */
    public function getVehicles(): Collection
    {
        return $this->vehicles;
    }

    public function addVehicle(Vehicle $vehicle): self
    {
        if (!$this->vehicles->contains($vehicle)) {
            $this->vehicles[] = $vehicle;
            $vehicle->setBusinessLead($this);
        }

        return $this;
    }

    public function removeVehicle(Vehicle $vehicle): self
    {
        if ($this->vehicles->removeElement($vehicle)) {
            // set the owning side to null (unless already changed)
            if ($vehicle->getBusinessLead() === $this) {
                $vehicle->setBusinessLead(null);
            }
        }

        return $this;
    }

    public function getCompanyRepresentative(): ?string
    {
        return $this->companyRepresentative;
    }

    public function setCompanyRepresentative(?string $companyRepresentative): self
    {
        $this->companyRepresentative = $companyRepresentative;

        return $this;
    }

    public function getBusinessAddress(): ?string
    {
        return $this->businessAddress;
    }

    public function setBusinessAddress(?string $businessAddress): self
    {
        $this->businessAddress = $businessAddress;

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

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function setEmail(?string $email): self
    {
        $this->email = $email;

        return $this;
    }

    public function getBrn(): ?string
    {
        return $this->brn;
    }

    public function setBrn(?string $brn): self
    {
        $this->brn = $brn;

        return $this;
    }

    public function getBrnFile(): ?File
    {
        return $this->brnFile;
    }

    public function setBrnFile(?File $brnFile): self
    {
        $this->brnFile = $brnFile;
        if (null !== $brnFile) {
            $this->updatedAt = new DateTime();
        }
        return $this;
    }

    // UserInterface implementation
    public function getRoles(): array
    {
        return ['ROLE_RCFA'];
    }

    public function getPassword(): string
    {
        return $this->password ?? '';
    }

    public function setPassword(string $password): self
    {
        $this->password = $password;

        return $this;
    }

    public function getSalt(): ?string
    {
        // Not needed when using bcrypt or argon
        return null;
    }

    public function getUsername(): string
    {
        return $this->name ?? '';
    }

    public function eraseCredentials(): void
    {
        // Nothing to erase for now
    }

    public function getUserIdentifier(): string
    {
        return $this->name ?? '';
    }

    /**
     * @return Collection<int, User>
     */
    public function getRepresentatives(): Collection
    {
        return $this->representatives;
    }

    public function addRepresentative(User $representative): self
    {
        if (!$this->representatives->contains($representative)) {
            $this->representatives[] = $representative;
            $representative->addBusinessLead($this);
        }

        return $this;
    }

    public function removeRepresentative(User $representative): self
    {
        if ($this->representatives->removeElement($representative)) {
            $representative->removeBusinessLead($this);
        }

        return $this;
    }
}
