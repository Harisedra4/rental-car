<?php

namespace App\Wp\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * IdriveIclStringPackages
 *
 * @ORM\Table(name="idrive_icl_string_packages")
 * @ORM\Entity
 */
class IdriveIclStringPackages
{
    /**
     * @var int
     *
     * @ORM\Column(name="ID", type="bigint", nullable=false, options={"unsigned"=true})
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="IDENTITY")
     */
    private $id;

    /**
     * @var string
     *
     * @ORM\Column(name="kind_slug", type="string", length=160, nullable=false)
     */
    private $kindSlug;

    /**
     * @var string
     *
     * @ORM\Column(name="kind", type="string", length=160, nullable=false)
     */
    private $kind;

    /**
     * @var string
     *
     * @ORM\Column(name="name", type="string", length=160, nullable=false)
     */
    private $name;

    /**
     * @var string
     *
     * @ORM\Column(name="title", type="string", length=160, nullable=false)
     */
    private $title;

    /**
     * @var string
     *
     * @ORM\Column(name="edit_link", type="text", length=65535, nullable=false)
     */
    private $editLink;

    /**
     * @var string
     *
     * @ORM\Column(name="view_link", type="text", length=65535, nullable=false)
     */
    private $viewLink;

    /**
     * @var int|null
     *
     * @ORM\Column(name="post_id", type="integer", nullable=true)
     */
    private $postId;

    /**
     * @var string|null
     *
     * @ORM\Column(name="word_count", type="string", length=2000, nullable=true)
     */
    private $wordCount;

    /**
     * @var string|null
     *
     * @ORM\Column(name="translator_note", type="text", length=0, nullable=true)
     */
    private $translatorNote;

    public function getId(): ?string
    {
        return $this->id;
    }

    public function getKindSlug(): ?string
    {
        return $this->kindSlug;
    }

    public function setKindSlug(string $kindSlug): self
    {
        $this->kindSlug = $kindSlug;

        return $this;
    }

    public function getKind(): ?string
    {
        return $this->kind;
    }

    public function setKind(string $kind): self
    {
        $this->kind = $kind;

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

    public function getTitle(): ?string
    {
        return $this->title;
    }

    public function setTitle(string $title): self
    {
        $this->title = $title;

        return $this;
    }

    public function getEditLink(): ?string
    {
        return $this->editLink;
    }

    public function setEditLink(string $editLink): self
    {
        $this->editLink = $editLink;

        return $this;
    }

    public function getViewLink(): ?string
    {
        return $this->viewLink;
    }

    public function setViewLink(string $viewLink): self
    {
        $this->viewLink = $viewLink;

        return $this;
    }

    public function getPostId(): ?int
    {
        return $this->postId;
    }

    public function setPostId(?int $postId): self
    {
        $this->postId = $postId;

        return $this;
    }

    public function getWordCount(): ?string
    {
        return $this->wordCount;
    }

    public function setWordCount(?string $wordCount): self
    {
        $this->wordCount = $wordCount;

        return $this;
    }

    public function getTranslatorNote(): ?string
    {
        return $this->translatorNote;
    }

    public function setTranslatorNote(?string $translatorNote): self
    {
        $this->translatorNote = $translatorNote;

        return $this;
    }


}
