<?php

namespace App\Legacy\Entity\Extra;


class ExtraReference
{
    /**
     * @var int $id
     */
    protected $id;

    /**
     * @var string $code
     */
    protected $code;

    /**
     * CarReference constructor.
     *
     * @param int $id
     * @param string $code
     */
    public function __construct(int $id, string $code)
    {
        $this->id   = $id;
        $this->code = $code;
    }

    /**
     * @param int $id
     * @param string $code
     *
     * @return \App\Legacy\Entity\Car\CarReference
     */
    public static function create(int $id, string $code): self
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