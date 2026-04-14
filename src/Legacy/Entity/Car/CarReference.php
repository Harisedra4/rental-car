<?php

namespace App\Legacy\Entity\Car;


use phpDocumentor\Reflection\Types\Self_;

class CarReference
{

    /**
     * @var int|null $id
     */
    protected $id;

    /**
     * @var string $code
     */
    protected $code;

    /**
     * CarReference constructor.
     *
     * @param int|null $id
     * @param string|null $code
     */
    public function __construct(?int $id = null, ?string $code = "")
    {
        $this->id   = $id;
        $this->code = $code;
    }

    /**
     * @param int|null $id
     * @param string|null $code
     *
     * @return CarReference
     */
    public static function create(?int $id = null, ?string $code = null): self
    {
        return new self($id, $code);
    }


    /**
     * @return int
     */
    public function getId(): int
    {
        return $this->id;
    }

    /**
     * @param int $id
     */
    public function setId(int $id): void
    {
        $this->id = $id;
    }

    /**
     * @return string
     */
    public function getCode(): string
    {
        return $this->code;
    }

    /**
     * @param string $code
     */
    public function setCode(string $code): void
    {
        $this->code = $code;
    }
}