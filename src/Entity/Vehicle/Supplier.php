<?php

namespace App\Entity\Vehicle;

use App\Entity\Interfacable\TimeTraceableInterface;
use App\Entity\Traitable\TimeTraceableTrait;
use App\Repository\Vehicle\SupplierRepository;
use DateTime;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\HttpFoundation\File\File;
use Vich\UploaderBundle\Mapping\Annotation as Vich;

/**
 * @ORM\Entity(repositoryClass=SupplierRepository::class)
 * @ORM\HasLifecycleCallbacks()
 * @Vich\Uploadable()
 */
class Supplier implements TimeTraceableInterface
{

    use TimeTraceableTrait;

    /**
     * @ORM\Id
     * @ORM\GeneratedValue
     * @ORM\Column(type="integer")
     */
    private $id;

    /**
     * @ORM\Column(type="string", length=36, nullable=false, unique=true)
     */
    private $uuid;

    /**
     * @ORM\Column(type="string", length=255, nullable=true)
     */
    private $name;

    /**
     * @ORM\OneToMany(targetEntity=Vehicle::class, mappedBy="supplier")
     */
    private $vehicles;

    /**
     * @ORM\Column(type="string", length=255)
     */
    private $type;

    /**
     * @ORM\Column(type="string", length=255, nullable=true)
     */
    private $address;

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
     * @ORM\Column(type="string", length=255, nullable=true)
     */
    private $phone;

    /**
     * @ORM\Column(type="string", length=255)
     */
    private $mainContact;

    /**
     * @ORM\Column(type="string", length=255)
     */
    private $email;

    /**
     * @ORM\Column(type="string", length=255, nullable=true)
     */
    private $bankDetail;

    /**
     * @ORM\Column(type="string", length=255, nullable=true)
     */
    private $status;

    /**
     * @ORM\Column(type="string", length=255, nullable=true)
     */
    private $directorId;

    /**
     * @var File|null
     * @Vich\UploadableField(mapping="suppliers", fileNameProperty="directorId")
     *
     */
    private $directorIdFile = null;

    public function __construct()
    {
        $this->vehicles = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(?string $name): self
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
            $vehicle->setSupplier($this);
        }

        return $this;
    }

    public function removeVehicle(Vehicle $vehicle): self
    {
        if ($this->vehicles->removeElement($vehicle)) {
            // set the owning side to null (unless already changed)
            if ($vehicle->getSupplier() === $this) {
                $vehicle->setSupplier(null);
            }
        }

        return $this;
    }

    public function getType(): ?string
    {
        return $this->type;
    }

    public function setType(string $type): self
    {
        $this->type = $type;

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

    public function getBrn(): ?string
    {
        return $this->brn;
    }

    public function setBrn(?string $brn): self
    {
        $this->brn = $brn;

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

    public function getMainContact(): ?string
    {
        return $this->mainContact;
    }

    public function setMainContact(string $mainContact): self
    {
        $this->mainContact = $mainContact;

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

    public function getBankDetail(): ?string
    {
        return $this->bankDetail;
    }

    public function setBankDetail(?string $bankDetail): self
    {
        $this->bankDetail = $bankDetail;

        return $this;
    }

    public function getStatus(): ?string
    {
        return $this->status;
    }

    public function setStatus(?string $status): self
    {
        $this->status = $status;

        return $this;
    }

    /**
     * @param mixed $uuid
     * @return Supplier
     */
    public function setUuid($uuid): Supplier
    {
        $this->uuid = $uuid;
        return $this;
    }

    /**
     * @return mixed
     */
    public function getUuid()
    {
        return $this->uuid;
    }

    public function statusClass(): string
    {
        switch ($this->status) {
            case 'ACTIVE':
                return 'success';
            case 'INACTIVE':
                return 'danger';
            case 'DELETED':
                return 'warning';
            default:
                return 'default';
        }
    }

    public function statusLabel(): string
    {
        switch ($this->status) {
            case 'ACTIVE':
                return 'Active';
            case 'INACTIVE':
                return 'Inactive';
            case 'DELETED':
                return 'Deleted';
            default:
                return 'Default';
        }
    }

    public function getBrnFile(): ?File
    {
        return $this->brnFile;
    }

    public function setBrnFile(?File $brnFile): Supplier
    {
        $this->brnFile = $brnFile;
        if (null !== $brnFile) {
            $this->updatedAt = new DateTime();
        }
        return $this;
    }

    public function getDirectorId(): ?string
    {
        return $this->directorId;
    }

    public function setDirectorId(?string $directorId): self
    {
        $this->directorId = $directorId;

        return $this;
    }

    public function getDirectorIdFile(): ?File
    {
        return $this->directorIdFile;
    }

    public function setDirectorIdFile(?File $directorIdFile): self
    {
        $this->directorIdFile = $directorIdFile;
        return $this;
    }

    public function __toString()
    {
        return $this->getName();
    }
}
