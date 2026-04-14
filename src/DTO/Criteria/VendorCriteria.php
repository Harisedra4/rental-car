<?php

namespace App\DTO\Criteria;


final class VendorCriteria
{
    public static function fromArray(array $criteria)
    {
        $self = new self();

        return $self;
    }
}
