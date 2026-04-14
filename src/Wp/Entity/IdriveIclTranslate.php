<?php

namespace App\Wp\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * IdriveIclTranslate
 *
 * @ORM\Table(name="idrive_icl_translate", indexes={@ORM\Index(name="job_id", columns={"job_id"})})
 * @ORM\Entity
 */
class IdriveIclTranslate
{
    /**
     * @var int
     *
     * @ORM\Column(name="tid", type="bigint", nullable=false, options={"unsigned"=true})
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="IDENTITY")
     */
    private $tid;

    /**
     * @var int
     *
     * @ORM\Column(name="job_id", type="bigint", nullable=false, options={"unsigned"=true})
     */
    private $jobId;

    /**
     * @var int
     *
     * @ORM\Column(name="content_id", type="bigint", nullable=false, options={"unsigned"=true})
     */
    private $contentId;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="timestamp", type="datetime", nullable=false, options={"default"="CURRENT_TIMESTAMP"})
     */
    private $timestamp = 'CURRENT_TIMESTAMP';

    /**
     * @var string
     *
     * @ORM\Column(name="field_type", type="string", length=160, nullable=false)
     */
    private $fieldType;

    /**
     * @var string
     *
     * @ORM\Column(name="field_wrap_tag", type="string", length=16, nullable=false)
     */
    private $fieldWrapTag;

    /**
     * @var string
     *
     * @ORM\Column(name="field_format", type="string", length=16, nullable=false)
     */
    private $fieldFormat;

    /**
     * @var bool
     *
     * @ORM\Column(name="field_translate", type="boolean", nullable=false)
     */
    private $fieldTranslate;

    /**
     * @var string
     *
     * @ORM\Column(name="field_data", type="text", length=0, nullable=false)
     */
    private $fieldData;

    /**
     * @var string
     *
     * @ORM\Column(name="field_data_translated", type="text", length=0, nullable=false)
     */
    private $fieldDataTranslated;

    /**
     * @var bool
     *
     * @ORM\Column(name="field_finished", type="boolean", nullable=false)
     */
    private $fieldFinished = '0';

    public function getTid(): ?string
    {
        return $this->tid;
    }

    public function getJobId(): ?string
    {
        return $this->jobId;
    }

    public function setJobId(string $jobId): self
    {
        $this->jobId = $jobId;

        return $this;
    }

    public function getContentId(): ?string
    {
        return $this->contentId;
    }

    public function setContentId(string $contentId): self
    {
        $this->contentId = $contentId;

        return $this;
    }

    public function getTimestamp(): ?\DateTimeInterface
    {
        return $this->timestamp;
    }

    public function setTimestamp(\DateTimeInterface $timestamp): self
    {
        $this->timestamp = $timestamp;

        return $this;
    }

    public function getFieldType(): ?string
    {
        return $this->fieldType;
    }

    public function setFieldType(string $fieldType): self
    {
        $this->fieldType = $fieldType;

        return $this;
    }

    public function getFieldWrapTag(): ?string
    {
        return $this->fieldWrapTag;
    }

    public function setFieldWrapTag(string $fieldWrapTag): self
    {
        $this->fieldWrapTag = $fieldWrapTag;

        return $this;
    }

    public function getFieldFormat(): ?string
    {
        return $this->fieldFormat;
    }

    public function setFieldFormat(string $fieldFormat): self
    {
        $this->fieldFormat = $fieldFormat;

        return $this;
    }

    public function getFieldTranslate(): ?bool
    {
        return $this->fieldTranslate;
    }

    public function setFieldTranslate(bool $fieldTranslate): self
    {
        $this->fieldTranslate = $fieldTranslate;

        return $this;
    }

    public function getFieldData(): ?string
    {
        return $this->fieldData;
    }

    public function setFieldData(string $fieldData): self
    {
        $this->fieldData = $fieldData;

        return $this;
    }

    public function getFieldDataTranslated(): ?string
    {
        return $this->fieldDataTranslated;
    }

    public function setFieldDataTranslated(string $fieldDataTranslated): self
    {
        $this->fieldDataTranslated = $fieldDataTranslated;

        return $this;
    }

    public function getFieldFinished(): ?bool
    {
        return $this->fieldFinished;
    }

    public function setFieldFinished(bool $fieldFinished): self
    {
        $this->fieldFinished = $fieldFinished;

        return $this;
    }


}
