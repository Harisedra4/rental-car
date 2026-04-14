<?php

namespace App\Legacy\Entity\Extra;


class ExtraPrice
{
    /**
     * @var \App\Legacy\Entity\Extra\ExtraReference
     */
    private $extraReference;

    /**
     * @var string
     */
    private $name;

    /**
     * @var int
     */
    private $price;

    public function __construct(
        ExtraReference $extraReference,
        string $name,
        int $price
    ){

        $this->extraReference = $extraReference;
        $this->name = $name;
        $this->price = $price;
    }

    public static function build(
        ExtraReference $extraReference,
        string $name,
        int $price
    ): self {
        return new self($extraReference, $name, $price);
    }

    /**
     * @return \App\Legacy\Entity\Extra\ExtraReference
     */
    public function getExtraReference(): \App\Legacy\Entity\Extra\ExtraReference
    {
        return $this->extraReference;
    }

    /**
     * @param \App\Legacy\Entity\Extra\ExtraReference $extraReference
     */
    public function setExtraReference(
      \App\Legacy\Entity\Extra\ExtraReference $extraReference
    ): void {
        $this->extraReference = $extraReference;
    }

    /**
     * @return string
     */
    public function getName(): string
    {
        return $this->name;
    }

    /**
     * @param string $name
     */
    public function setName(string $name): void
    {
        $this->name = $name;
    }

    /**
     * @return int
     */
    public function getPrice(): int
    {
        return $this->price;
    }

    /**
     * @param int $price
     */
    public function setPrice(int $price): void
    {
        $this->price = $price;
    }
}