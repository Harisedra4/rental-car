<?php

namespace App\DTO\Criteria;


class TransactionCriteria
{
    const CRITERIA_DATE_FROM = 'dateFrom';
    const CRITERIA_DATE_TO = 'dateTo';
    const CRITERIA_VENDOR = 'vendor';

    private $dateFrom;
    private $dateTo;
    private $vendor;

    public static function fromArray(array $payload)
    {
        $self = new self();

        if (isset($payload[self::CRITERIA_DATE_FROM])) {
            $self->dateFrom = $payload[self::CRITERIA_DATE_FROM];
        }

        if (isset($payload[self::CRITERIA_DATE_TO])) {
            $self->dateTo = $payload[self::CRITERIA_DATE_TO];
        }

        if (isset($payload[self::CRITERIA_VENDOR])) {
            $self->vendor = $payload[self::CRITERIA_VENDOR];
        }

        return $self;
    }

    /**
     * @return mixed
     */
    public function getDateFrom(): ?\DateTime
    {
        if (!empty($this->dateFrom)) {
            return \DateTime::createFromFormat('m/d/Y', $this->dateFrom);
        }

        return null;
    }

    /**
     * @param mixed $dateFrom
     */
    public function setDateFrom($dateFrom): void
    {
        $this->dateFrom = $dateFrom;
    }

    public function hasDateFrom(): bool
    {
        return !empty($this->dateFrom);
    }

    /**
     * @return mixed
     */
    public function getDateTo(): ?\DateTime
    {
        if (!empty($this->dateTo)) {
            return \DateTime::createFromFormat('m/d/Y', $this->dateTo);
        }

        return $this->dateTo;
    }

    /**
     * @param mixed $dateTo
     */
    public function setDateTo($dateTo): void
    {
        $this->dateTo = $dateTo;
    }

    public function hasDateTo(): bool
    {
        return !empty($this->dateTo);
    }

    /**
     * @return mixed
     */
    public function getVendor()
    {
        return (int)$this->vendor;
    }

    /**
     * @param mixed $vendor
     */
    public function setVendor($vendor): void
    {
        $this->vendor = $vendor;
    }

    public function hasVendor(): bool
    {
        return !empty($this->vendor);
    }
}
