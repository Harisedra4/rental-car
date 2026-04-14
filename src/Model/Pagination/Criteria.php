<?php

namespace App\Model\Pagination;


final class Criteria
{
    public $criteria;

    public function __construct(?array $criteria = [])
    {
        $this->criteria = $criteria;
    }

    public static function fromArray(array $criteria): Criteria
    {
        return new self($criteria);
    }
}
