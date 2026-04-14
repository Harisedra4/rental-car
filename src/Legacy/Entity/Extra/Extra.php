<?php

namespace App\Legacy\Entity\Extra;


class Extra
{
    const EXTRA_ADDITIONAL_DRIVER = 'Additional Driver';

    /**
     * @var ExtraReference $extraReference
     */
    protected $extraReference;

    /**
     * @var string $name
     */
    protected $name;

    /**
     * @var int $quantity
     */
    protected $quantity;

    /**
     * Extra constructor.
     *
     * @param ExtraReference $extraReference
     * @param string $name
     * @param int $quantity
     */
    public function __construct(
        ExtraReference $extraReference,
        string $name,
        int $quantity
    ) {
        $this->extraReference = $extraReference;
        $this->name           = $name;
        $this->quantity       = $quantity;
    }

    /**
     * @return ExtraReference
     */
    public function getExtraReference(): ExtraReference
    {
        return $this->extraReference;
    }

    /**
     * @param ExtraReference $extraReference
     */
    public function setExtraReference(ExtraReference $extraReference): void
    {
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
    public function getQuantity(): int
    {
        return $this->quantity;
    }

    /**
     * @param int $quantity
     */
    public function setQuantity(int $quantity): void
    {
        $this->quantity = $quantity;
    }
}
