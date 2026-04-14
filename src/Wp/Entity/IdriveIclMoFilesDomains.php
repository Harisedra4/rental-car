<?php

namespace App\Wp\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * IdriveIclMoFilesDomains
 *
 * @ORM\Table(name="idrive_icl_mo_files_domains", uniqueConstraints={@ORM\UniqueConstraint(name="file_path_md5_UNIQUE", columns={"file_path_md5"})})
 * @ORM\Entity
 */
class IdriveIclMoFilesDomains
{
    /**
     * @var int
     *
     * @ORM\Column(name="id", type="integer", nullable=false)
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="IDENTITY")
     */
    private $id;

    /**
     * @var string
     *
     * @ORM\Column(name="file_path", type="string", length=250, nullable=false)
     */
    private $filePath;

    /**
     * @var string
     *
     * @ORM\Column(name="file_path_md5", type="string", length=32, nullable=false)
     */
    private $filePathMd5;

    /**
     * @var string
     *
     * @ORM\Column(name="domain", type="string", length=160, nullable=false)
     */
    private $domain;

    /**
     * @var string
     *
     * @ORM\Column(name="status", type="string", length=20, nullable=false, options={"default"="not_imported"})
     */
    private $status = 'not_imported';

    /**
     * @var int
     *
     * @ORM\Column(name="num_of_strings", type="integer", nullable=false)
     */
    private $numOfStrings = '0';

    /**
     * @var int
     *
     * @ORM\Column(name="last_modified", type="integer", nullable=false)
     */
    private $lastModified;

    /**
     * @var string
     *
     * @ORM\Column(name="component_type", type="string", length=0, nullable=false, options={"default"="other"})
     */
    private $componentType = 'other';

    /**
     * @var string|null
     *
     * @ORM\Column(name="component_id", type="string", length=100, nullable=true)
     */
    private $componentId;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getFilePath(): ?string
    {
        return $this->filePath;
    }

    public function setFilePath(string $filePath): self
    {
        $this->filePath = $filePath;

        return $this;
    }

    public function getFilePathMd5(): ?string
    {
        return $this->filePathMd5;
    }

    public function setFilePathMd5(string $filePathMd5): self
    {
        $this->filePathMd5 = $filePathMd5;

        return $this;
    }

    public function getDomain(): ?string
    {
        return $this->domain;
    }

    public function setDomain(string $domain): self
    {
        $this->domain = $domain;

        return $this;
    }

    public function getStatus(): ?string
    {
        return $this->status;
    }

    public function setStatus(string $status): self
    {
        $this->status = $status;

        return $this;
    }

    public function getNumOfStrings(): ?int
    {
        return $this->numOfStrings;
    }

    public function setNumOfStrings(int $numOfStrings): self
    {
        $this->numOfStrings = $numOfStrings;

        return $this;
    }

    public function getLastModified(): ?int
    {
        return $this->lastModified;
    }

    public function setLastModified(int $lastModified): self
    {
        $this->lastModified = $lastModified;

        return $this;
    }

    public function getComponentType(): ?string
    {
        return $this->componentType;
    }

    public function setComponentType(string $componentType): self
    {
        $this->componentType = $componentType;

        return $this;
    }

    public function getComponentId(): ?string
    {
        return $this->componentId;
    }

    public function setComponentId(?string $componentId): self
    {
        $this->componentId = $componentId;

        return $this;
    }


}
