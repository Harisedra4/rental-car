<?php

namespace App\Wp\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * IdriveIclTranslationDownloads
 *
 * @ORM\Table(name="idrive_icl_translation_downloads")
 * @ORM\Entity
 */
class IdriveIclTranslationDownloads
{
    /**
     * @var int
     *
     * @ORM\Column(name="editor_job_id", type="bigint", nullable=false, options={"unsigned"=true})
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="IDENTITY")
     */
    private $editorJobId;

    /**
     * @var string
     *
     * @ORM\Column(name="download_url", type="string", length=2000, nullable=false)
     */
    private $downloadUrl;

    /**
     * @var int|null
     *
     * @ORM\Column(name="lock_timestamp", type="integer", nullable=true, options={"unsigned"=true})
     */
    private $lockTimestamp;

    public function getEditorJobId(): ?string
    {
        return $this->editorJobId;
    }

    public function getDownloadUrl(): ?string
    {
        return $this->downloadUrl;
    }

    public function setDownloadUrl(string $downloadUrl): self
    {
        $this->downloadUrl = $downloadUrl;

        return $this;
    }

    public function getLockTimestamp(): ?int
    {
        return $this->lockTimestamp;
    }

    public function setLockTimestamp(?int $lockTimestamp): self
    {
        $this->lockTimestamp = $lockTimestamp;

        return $this;
    }


}
