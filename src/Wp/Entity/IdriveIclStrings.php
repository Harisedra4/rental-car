<?php

namespace App\Wp\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * IdriveIclStrings
 *
 * @ORM\Table(name="idrive_icl_strings", uniqueConstraints={@ORM\UniqueConstraint(name="uc_domain_name_context_md5", columns={"domain_name_context_md5"})}, indexes={@ORM\Index(name="context", columns={"context"}), @ORM\Index(name="icl_strings_name", columns={"name"}), @ORM\Index(name="icl_strings_translation_priority", columns={"translation_priority"}), @ORM\Index(name="language_context", columns={"language", "context"}), @ORM\Index(name="string_package_id", columns={"string_package_id"})})
 * @ORM\Entity
 */
class IdriveIclStrings
{
    /**
     * @var int
     *
     * @ORM\Column(name="id", type="bigint", nullable=false, options={"unsigned"=true})
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="IDENTITY")
     */
    private $id;

    /**
     * @var string
     *
     * @ORM\Column(name="language", type="string", length=7, nullable=false)
     */
    private $language;

    /**
     * @var string
     *
     * @ORM\Column(name="context", type="string", length=160, nullable=false)
     */
    private $context;

    /**
     * @var string
     *
     * @ORM\Column(name="name", type="string", length=160, nullable=false)
     */
    private $name;

    /**
     * @var string
     *
     * @ORM\Column(name="value", type="text", length=0, nullable=false)
     */
    private $value;

    /**
     * @var int|null
     *
     * @ORM\Column(name="string_package_id", type="bigint", nullable=true, options={"unsigned"=true})
     */
    private $stringPackageId;

    /**
     * @var int|null
     *
     * @ORM\Column(name="location", type="bigint", nullable=true, options={"unsigned"=true})
     */
    private $location;

    /**
     * @var string
     *
     * @ORM\Column(name="wrap_tag", type="string", length=16, nullable=false)
     */
    private $wrapTag;

    /**
     * @var string
     *
     * @ORM\Column(name="type", type="string", length=40, nullable=false, options={"default"="LINE"})
     */
    private $type = 'LINE';

    /**
     * @var string|null
     *
     * @ORM\Column(name="title", type="string", length=160, nullable=true)
     */
    private $title;

    /**
     * @var bool
     *
     * @ORM\Column(name="status", type="boolean", nullable=false)
     */
    private $status;

    /**
     * @var string
     *
     * @ORM\Column(name="gettext_context", type="text", length=65535, nullable=false)
     */
    private $gettextContext;

    /**
     * @var string
     *
     * @ORM\Column(name="domain_name_context_md5", type="string", length=32, nullable=false)
     */
    private $domainNameContextMd5;

    /**
     * @var string
     *
     * @ORM\Column(name="translation_priority", type="string", length=160, nullable=false)
     */
    private $translationPriority;

    /**
     * @var int|null
     *
     * @ORM\Column(name="word_count", type="integer", nullable=true, options={"unsigned"=true})
     */
    private $wordCount;

    /**
     * @var bool
     *
     * @ORM\Column(name="string_type", type="boolean", nullable=false)
     */
    private $stringType = '0';

    /**
     * @var string|null
     *
     * @ORM\Column(name="component_id", type="string", length=500, nullable=true)
     */
    private $componentId;

    /**
     * @var bool
     *
     * @ORM\Column(name="component_type", type="boolean", nullable=false)
     */
    private $componentType = '0';

    public function getId(): ?string
    {
        return $this->id;
    }

    public function getLanguage(): ?string
    {
        return $this->language;
    }

    public function setLanguage(string $language): self
    {
        $this->language = $language;

        return $this;
    }

    public function getContext(): ?string
    {
        return $this->context;
    }

    public function setContext(string $context): self
    {
        $this->context = $context;

        return $this;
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

    public function getValue(): ?string
    {
        return $this->value;
    }

    public function setValue(string $value): self
    {
        $this->value = $value;

        return $this;
    }

    public function getStringPackageId(): ?string
    {
        return $this->stringPackageId;
    }

    public function setStringPackageId(?string $stringPackageId): self
    {
        $this->stringPackageId = $stringPackageId;

        return $this;
    }

    public function getLocation(): ?string
    {
        return $this->location;
    }

    public function setLocation(?string $location): self
    {
        $this->location = $location;

        return $this;
    }

    public function getWrapTag(): ?string
    {
        return $this->wrapTag;
    }

    public function setWrapTag(string $wrapTag): self
    {
        $this->wrapTag = $wrapTag;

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

    public function getTitle(): ?string
    {
        return $this->title;
    }

    public function setTitle(?string $title): self
    {
        $this->title = $title;

        return $this;
    }

    public function getStatus(): ?bool
    {
        return $this->status;
    }

    public function setStatus(bool $status): self
    {
        $this->status = $status;

        return $this;
    }

    public function getGettextContext(): ?string
    {
        return $this->gettextContext;
    }

    public function setGettextContext(string $gettextContext): self
    {
        $this->gettextContext = $gettextContext;

        return $this;
    }

    public function getDomainNameContextMd5(): ?string
    {
        return $this->domainNameContextMd5;
    }

    public function setDomainNameContextMd5(string $domainNameContextMd5): self
    {
        $this->domainNameContextMd5 = $domainNameContextMd5;

        return $this;
    }

    public function getTranslationPriority(): ?string
    {
        return $this->translationPriority;
    }

    public function setTranslationPriority(string $translationPriority): self
    {
        $this->translationPriority = $translationPriority;

        return $this;
    }

    public function getWordCount(): ?int
    {
        return $this->wordCount;
    }

    public function setWordCount(?int $wordCount): self
    {
        $this->wordCount = $wordCount;

        return $this;
    }

    public function getStringType(): ?bool
    {
        return $this->stringType;
    }

    public function setStringType(bool $stringType): self
    {
        $this->stringType = $stringType;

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

    public function getComponentType(): ?bool
    {
        return $this->componentType;
    }

    public function setComponentType(bool $componentType): self
    {
        $this->componentType = $componentType;

        return $this;
    }


}
