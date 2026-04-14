<?php

namespace App\Legacy\Entity\Payment;


use App\Legacy\Entity\Booking\BookingReference;

class Payment
{
    /**
     * @var BookingReference $bookingReference
     */
    protected $bookingReference;

    /**
     * @var integer $balance
     */
    protected $balance;

    /**
     * @var integer $deposit
     */
    protected $deposit;

    /**
     * @var integer $due
     */
    protected $due;

    /**
     * Payment constructor.
     * @param BookingReference $bookingReference
     * @param int $balance
     * @param int $deposit
     * @param int $due
     */
    public function __construct(
        BookingReference $bookingReference,
        int $balance,
        int $deposit,
        int $due
    ) {
        $this->bookingReference = $bookingReference;
        $this->balance = $balance;
        $this->deposit = $deposit;
        $this->due = $due;
    }

    public static function build(
        BookingReference $bookingReference,
        int $balance,
        int $deposit,
        int $due
    ): self {
        return new self($bookingReference, $balance, $deposit, $due);
    }

    /**
     * @return BookingReference
     */
    public function getBookingReference(): BookingReference
    {
        return $this->bookingReference;
    }

    /**
     * @param BookingReference $bookingReference
     */
    public function setBookingReference(BookingReference $bookingReference): void
    {
        $this->bookingReference = $bookingReference;
    }

    /**
     * @return int
     */
    public function getBalance(): int
    {
        return $this->balance;
    }

    /**
     * @param int $balance
     */
    public function setBalance(int $balance): void
    {
        $this->balance = $balance;
    }

    /**
     * @return int
     */
    public function getDeposit(): int
    {
        return $this->deposit;
    }

    /**
     * @param int $deposit
     */
    public function setDeposit(int $deposit): void
    {
        $this->deposit = $deposit;
    }

    /**
     * @return int
     */
    public function getDue(): int
    {
        return $this->due;
    }

    /**
     * @param int $due
     */
    public function setDue(int $due): void
    {
        $this->due = $due;
    }
}
