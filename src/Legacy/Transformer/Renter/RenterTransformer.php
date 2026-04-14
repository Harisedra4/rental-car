<?php

namespace App\Legacy\Transformer\Renter;


use App\Legacy\Entity\Renter\Renter;

class RenterTransformer
{
    public function fromDb(array $properties): Renter
    {
        return new Renter(
            $properties['customer_id'],
            $properties['title'],
            $properties['first_name'],
            $properties['last_name'],
            $properties['street_address'],
            $properties['city'],
            $properties['country'],
            $properties['phone'],
            $properties['email']
        );
    }
}
