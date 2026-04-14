<?php

namespace App\Wp\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * IdriveIclTranslateJob
 *
 * @ORM\Table(name="idrive_icl_translate_job", indexes={@ORM\Index(name="rid", columns={"rid", "translator_id"})})
 * @ORM\Entity
 */
class IdriveIclTranslateJob
{
    /**
     * @var int
     *
     * @ORM\Column(name="job_id", type="bigint", nullable=false, options={"unsigned"=true})
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="IDENTITY")
     */
    private $jobId;

    /**
     * @var int
     *
     * @ORM\Column(name="rid", type="bigint", nullable=false, options={"unsigned"=true})
     */
    private $rid;

    /**
     * @var int
     *
     * @ORM\Column(name="translator_id", type="integer", nullable=false, options={"unsigned"=true})
     */
    private $translatorId;

    /**
     * @var bool
     *
     * @ORM\Column(name="translated", type="boolean", nullable=false)
     */
    private $translated = '0';

    /**
     * @var int
     *
     * @ORM\Column(name="manager_id", type="integer", nullable=false, options={"unsigned"=true})
     */
    private $managerId;

    /**
     * @var int|null
     *
     * @ORM\Column(name="revision", type="integer", nullable=true, options={"unsigned"=true})
     */
    private $revision;

    /**
     * @var string|null
     *
     * @ORM\Column(name="title", type="string", length=160, nullable=true)
     */
    private $title;

    /**
     * @var \DateTime|null
     *
     * @ORM\Column(name="deadline_date", type="datetime", nullable=true)
     */
    private $deadlineDate;

    /**
     * @var \DateTime|null
     *
     * @ORM\Column(name="completed_date", type="datetime", nullable=true)
     */
    private $completedDate;

    /**
     * @var string|null
     *
     * @ORM\Column(name="editor", type="string", length=16, nullable=true)
     */
    private $editor;

    /**
     * @var int|null
     *
     * @ORM\Column(name="editor_job_id", type="bigint", nullable=true, options={"unsigned"=true})
     */
    private $editorJobId;

    /**
     * @var bool
     *
     * @ORM\Column(name="automatic", type="boolean", nullable=false)
     */
    private $automatic = '0';

    /**
     * @var int|null
     *
     * @ORM\Column(name="ate_sync_count", type="integer", nullable=true, options={"unsigned"=true})
     */
    private $ateSyncCount = '0';

    public function getJobId(): ?string
    {
        return $this->jobId;
    }

    public function getRid(): ?string
    {
        return $this->rid;
    }

    public function setRid(string $rid): self
    {
        $this->rid = $rid;

        return $this;
    }

    public function getTranslatorId(): ?int
    {
        return $this->translatorId;
    }

    public function setTranslatorId(int $translatorId): self
    {
        $this->translatorId = $translatorId;

        return $this;
    }

    public function getTranslated(): ?bool
    {
        return $this->translated;
    }

    public function setTranslated(bool $translated): self
    {
        $this->translated = $translated;

        return $this;
    }

    public function getManagerId(): ?int
    {
        return $this->managerId;
    }

    public function setManagerId(int $managerId): self
    {
        $this->managerId = $managerId;

        return $this;
    }

    public function getRevision(): ?int
    {
        return $this->revision;
    }

    public function setRevision(?int $revision): self
    {
        $this->revision = $revision;

        return $this;
    }

    public function getTitle(): ?string
    {
        return $this->title;
    }

    public function setTitle(?string $title): self
    {
        $this->title = $title;

        return $this;
    }

    public function getDeadlineDate(): ?\DateTimeInterface
    {
        return $this->deadlineDate;
    }

    public function setDeadlineDate(?\DateTimeInterface $deadlineDate): self
    {
        $this->deadlineDate = $deadlineDate;

        return $this;
    }

    public function getCompletedDate(): ?\DateTimeInterface
    {
        return $this->completedDate;
    }

    public function setCompletedDate(?\DateTimeInterface $completedDate): self
    {
        $this->completedDate = $completedDate;

        return $this;
    }

    public function getEditor(): ?string
    {
        return $this->editor;
    }

    public function setEditor(?string $editor): self
    {
        $this->editor = $editor;

        return $this;
    }

    public function getEditorJobId(): ?string
    {
        return $this->editorJobId;
    }

    public function setEditorJobId(?string $editorJobId): self
    {
        $this->editorJobId = $editorJobId;

        return $this;
    }

    public function getAutomatic(): ?bool
    {
        return $this->automatic;
    }

    public function setAutomatic(bool $automatic): self
    {
        $this->automatic = $automatic;

        return $this;
    }

    public function getAteSyncCount(): ?int
    {
        return $this->ateSyncCount;
    }

    public function setAteSyncCount(?int $ateSyncCount): self
    {
        $this->ateSyncCount = $ateSyncCount;

        return $this;
    }


}
