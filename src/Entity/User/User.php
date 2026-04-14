<?php

namespace App\Entity\User;

use App\Entity\JobAssignment;
use App\Entity\Incident;
use App\Entity\Vehicle\BusinessLead;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Security\Core\User\UserInterface;

/**
 * @ORM\Entity(repositoryClass="App\Repository\UserRepository")
 */
class User implements UserInterface
{
    /**
     * @ORM\Id()
     * @ORM\GeneratedValue()
     * @ORM\Column(type="integer")
     */
    private $id;

    /**
     * @ORM\Column(type="string", length=36, nullable=false, unique=true)
     */
    private $uuid;

    /**
     * @ORM\Column(type="string", length=100, unique=true)
     */
    private $username;

    /**
     * @ORM\Column(type="string", length=180, unique=true)
     */
    private $email;

    /**
     * @ORM\Column(type="json")
     */
    private $roles = [];

    /**
     * @var string The hashed password
     * @ORM\Column(type="string")
     */
    private $password;

    /**
     * @ORM\Column(type="string", length=255)
     */
    private $name;

    /**
     * @ORM\Column(type="boolean", nullable=false)
     */
    private $isActive = true;

    /**
     * @ORM\ManyToMany(targetEntity=UserCategory::class, inversedBy="users")
     */
    private $userCategory;

    /**
     * @ORM\OneToMany(targetEntity=JobAssignment::class, mappedBy="assignedRep", orphanRemoval=true)
     */
    private $jobAssignments;

    /**
     * @ORM\Column(type="string", length=255, nullable=true)
     */
    private $phone;

    /**
     * @ORM\ManyToMany(targetEntity=BusinessLead::class, inversedBy="representatives")
     */
    private $businessLeads;

    /**
     * @ORM\OneToMany(targetEntity=Incident::class, mappedBy="assignedRep", orphanRemoval=true)
     */
    private $incidents;

    public function __construct()
    {
        $this->userCategory = new ArrayCollection();
        $this->jobAssignments = new ArrayCollection();
        $this->businessLeads = new ArrayCollection();
        $this->incidents = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    /**
     * @return mixed
     */
    public function getUuid()
    {
        return $this->uuid;
    }

    /**
     * @param mixed $uuid
     */
    public function setUuid($uuid): void
    {
        $this->uuid = $uuid;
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

    /**
     * A visual identifier that represents this user.
     *
     * @see UserInterface
     */
    public function getUsername(): string
    {
        return (string) $this->username;
    }

    public function setUsername(string $username): self
    {
        $this->username = $username;

        return $this;
    }

    /**
     * @see UserInterface
     */
    public function getRoles(): array
    {
        $roles = $this->roles;

        foreach ($this->getUserCategory() as $userCategory) {
            $roles = array_merge($roles, $userCategory->getRoles());
        }

        // guarantee every user at least has ROLE_USER
        $roles[] = 'ROLE_USER';

        return array_unique($roles);
    }

    public function setRoles(array $roles): self
    {
        $this->roles = $roles;

        return $this;
    }

    /**
     * @see UserInterface
     */
    public function getPassword(): string
    {
        return (string) $this->password;
    }

    public function setPassword(string $password): self
    {
        $this->password = $password;

        return $this;
    }

    /**
     * @see UserInterface
     */
    public function getSalt()
    {
        // not needed when using the "bcrypt" algorithm in security.yaml
    }

    /**
     * @see UserInterface
     */
    public function eraseCredentials()
    {
        // If you store any temporary, sensitive data on the user, clear it here
        // $this->plainPassword = null;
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
     * @return mixed
     */
    public function getIsActive()
    {
        return $this->isActive;
    }

    /**
     * @param mixed $isActive
     */
    public function setIsActive($isActive): void
    {
        $this->isActive = $isActive;
    }

    /**
     * @return Collection<int, UserCategory>
     */
    public function getUserCategory(): Collection
    {
        return $this->userCategory;
    }

    public function addUserCategory(UserCategory $userCategory): self
    {
        if (!$this->userCategory->contains($userCategory)) {
            $this->userCategory[] = $userCategory;
        }

        return $this;
    }

    public function removeUserCategory(UserCategory $userCategory): self
    {
        $this->userCategory->removeElement($userCategory);

        return $this;
    }

    /**
     * @return Collection<int, JobAssignment>
     */
    public function getJobAssignments(): Collection
    {
        return $this->jobAssignments;
    }

    public function addJobAssignment(JobAssignment $jobAssignment): self
    {
        if (!$this->jobAssignments->contains($jobAssignment)) {
            $this->jobAssignments[] = $jobAssignment;
            $jobAssignment->setAssignedRep($this);
        }

        return $this;
    }

    public function removeJobAssignment(JobAssignment $jobAssignment): self
    {
        if ($this->jobAssignments->removeElement($jobAssignment)) {
            // set the owning side to null (unless already changed)
            if ($jobAssignment->getAssignedRep() === $this) {
                $jobAssignment->setAssignedRep(null);
            }
        }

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

    /**
     * @return Collection<int, BusinessLead>
     */
    public function getBusinessLeads(): Collection
    {
        return $this->businessLeads;
    }

    public function addBusinessLead(BusinessLead $businessLead): self
    {
        if (!$this->businessLeads->contains($businessLead)) {
            $this->businessLeads[] = $businessLead;
        }

        return $this;
    }

    public function removeBusinessLead(BusinessLead $businessLead): self
    {
        $this->businessLeads->removeElement($businessLead);

        return $this;
    }
    public function getIncidents(): Collection
    {
        return $this->incidents;
    }

    public function addIncident(Incident $incident): self
    {
        if (!$this->incidents->contains($incident)) {
            $this->incidents[] = $incident;
            $incident->setAssignedRep($this);
        }

        return $this;
    }

    public function removeIncident(Incident $incident): self
    {
        if ($this->incidents->removeElement($incident)) {
            if ($incident->getAssignedRep() === $this) {
                $incident->setAssignedRep(null);
            }
        }

        return $this;
    }

}
