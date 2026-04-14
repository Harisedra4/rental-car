<?php

namespace App\Legacy\Transformer\Extra;


use App\Legacy\Entity\Extra\Extra;
use App\Legacy\Entity\Extra\ExtraReference;

class ExtraTransformer
{
    public function fromDb(array $properties): Extra
    {
        return new Extra(
            ExtraReference::create(
                $properties['extra_id'],
                $properties['extra_sku']
            ),
            $properties['extra_name'],
            $properties['units_booked']
        );
    }
}