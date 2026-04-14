<?php

namespace App\Legacy\Transformer\Extra;


use App\Legacy\Entity\Extra\ExtraPrice;
use App\Legacy\Entity\Extra\ExtraReference;

class ExtraPriceTransformer
{
    public function fromDb(array $properties): ExtraPrice
    {
        return ExtraPrice::build(
            ExtraReference::create(
                $properties['extra_id'],
                $properties['extra_sku']
            ),
            $properties['extra_name'],
            (int) $properties['price']
        );
    }
}