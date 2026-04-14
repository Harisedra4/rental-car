<?php

namespace App\Entity;

use App\Entity\Interfacable\TimeTraceableInterface;
use App\Entity\Traitable\TimeTraceableTrait;
use App\Entity\User\User;
use App\Repository\JobAssignmentRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;

/**
 * @ORM\Entity(repositoryClass=JobAssignmentRepository::class)
 * @ORM\Table(name="job_assignment", uniqueConstraints={
 *     @ORM\UniqueConstraint(name="booking_task_unique", columns={"booking_ref", "task_type"})
 * })
 * @UniqueEntity(fields={"bookingRef", "taskType"}, message="This booking with this task type is already assigned to a representative")
 * @ORM\HasLifecycleCallbacks()
 */
class JobAssignment implements TimeTraceableInterface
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
    private $bookingRef;

    /**
     * @ORM\Column(type="string", length=255, nullable=true)
     */
    private $taskType;

    /**
     * @ORM\Column(type="datetime")
     */
    private $assignmentDate;

    /**
     * @ORM\Column(type="string", length=255, nullable=true)
     */
    private $actionId;

    /**
     * @ORM\ManyToOne(targetEntity=User::class, inversedBy="jobAssignments")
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

    public function getBookingRefWithActionType(): ?string
    {
        return $this->getBookingRef() . '-' . $this->getTaskType();
    }

    public function setBookingRef(string $bookingRef): self
    {
        $this->bookingRef = $bookingRef;

        return $this;
    }

    public function getTaskType(): ?string
    {
        return $this->taskType;
    }

    public function setTaskType(?string $taskType): self
    {
        $this->taskType = $taskType;

        return $this;
    }

    public function getAssignmentDate(): ?\DateTimeInterface
    {
        return $this->assignmentDate;
    }

    public function setAssignmentDate(\DateTimeInterface $assignmentDate): self
    {
        $this->assignmentDate = $assignmentDate;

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

    public function getActionId(): ?string
    {
        return $this->actionId;
    }

    public function setActionId(?string $actionId): self
    {
        $this->actionId = $actionId;

        return $this;
    }
}
