<?php

namespace App\Wp\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * IdriveIclBackgroundTask
 *
 * @ORM\Table(name="idrive_icl_background_task")
 * @ORM\Entity
 */
class IdriveIclBackgroundTask
{
    /**
     * @var int
     *
     * @ORM\Column(name="task_id", type="bigint", nullable=false, options={"unsigned"=true})
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="IDENTITY")
     */
    private $taskId;

    /**
     * @var string
     *
     * @ORM\Column(name="task_type", type="string", length=500, nullable=false)
     */
    private $taskType;

    /**
     * @var int
     *
     * @ORM\Column(name="task_status", type="smallint", nullable=false, options={"unsigned"=true})
     */
    private $taskStatus = '0';

    /**
     * @var \DateTime|null
     *
     * @ORM\Column(name="starting_date", type="datetime", nullable=true)
     */
    private $startingDate;

    /**
     * @var int
     *
     * @ORM\Column(name="total_count", type="integer", nullable=false, options={"unsigned"=true})
     */
    private $totalCount = '0';

    /**
     * @var int
     *
     * @ORM\Column(name="completed_count", type="integer", nullable=false, options={"unsigned"=true})
     */
    private $completedCount = '0';

    /**
     * @var string|null
     *
     * @ORM\Column(name="completed_ids", type="text", length=65535, nullable=true)
     */
    private $completedIds;

    /**
     * @var string|null
     *
     * @ORM\Column(name="payload", type="text", length=65535, nullable=true)
     */
    private $payload;

    /**
     * @var int
     *
     * @ORM\Column(name="retry_count", type="smallint", nullable=false, options={"unsigned"=true})
     */
    private $retryCount = '0';

    public function getTaskId(): ?string
    {
        return $this->taskId;
    }

    public function getTaskType(): ?string
    {
        return $this->taskType;
    }

    public function setTaskType(string $taskType): self
    {
        $this->taskType = $taskType;

        return $this;
    }

    public function getTaskStatus(): ?int
    {
        return $this->taskStatus;
    }

    public function setTaskStatus(int $taskStatus): self
    {
        $this->taskStatus = $taskStatus;

        return $this;
    }

    public function getStartingDate(): ?\DateTimeInterface
    {
        return $this->startingDate;
    }

    public function setStartingDate(?\DateTimeInterface $startingDate): self
    {
        $this->startingDate = $startingDate;

        return $this;
    }

    public function getTotalCount(): ?int
    {
        return $this->totalCount;
    }

    public function setTotalCount(int $totalCount): self
    {
        $this->totalCount = $totalCount;

        return $this;
    }

    public function getCompletedCount(): ?int
    {
        return $this->completedCount;
    }

    public function setCompletedCount(int $completedCount): self
    {
        $this->completedCount = $completedCount;

        return $this;
    }

    public function getCompletedIds(): ?string
    {
        return $this->completedIds;
    }

    public function setCompletedIds(?string $completedIds): self
    {
        $this->completedIds = $completedIds;

        return $this;
    }

    public function getPayload(): ?string
    {
        return $this->payload;
    }

    public function setPayload(?string $payload): self
    {
        $this->payload = $payload;

        return $this;
    }

    public function getRetryCount(): ?int
    {
        return $this->retryCount;
    }

    public function setRetryCount(int $retryCount): self
    {
        $this->retryCount = $retryCount;

        return $this;
    }


}
