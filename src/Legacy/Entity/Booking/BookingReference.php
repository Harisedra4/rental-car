<?php

namespace App\Legacy\Entity\Booking;


class BookingReference
{
    /**
     * @var int $id
     */
    protected $id;

    /**
     * @var string $code
     */
    protected $code;

    public function __construct(
        int $id,
        string $code
    ) {
        $this->id = $id;
        $this->code = $code;
    }

    /**
     * @param string $id
     * @return BookingReference
     */
    public static function create(
        int $id,
        string $code
    ): self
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
