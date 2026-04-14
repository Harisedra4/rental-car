<?php

namespace App\Legacy\Transformer\Car;


use App\Legacy\Entity\Car\Car;
use App\Legacy\Entity\Car\CarReference;

class CarTransformer
{
    public function fromDb(array $properties): Car
    {
        if (isset($properties['car'])) {
            $properties = $properties['car'];
        }

        return new Car(
            CarReference::create(
                $properties['item_id'],
                $properties['item_sku'] ?? ""
            ),
            $properties['model_name'],
            $properties['manufacturer_title'],
            $properties['mileage'],
            $properties['engine_capacity'],
            $properties['fuel_type_title'],
            $properties['body_type_title'],
            $properties['transmission_type_title'],
            $properties['item_image_1'],
            $properties['units_booked'] ?? 0,
            $properties['price_group_name'] ?? ''
        );
    }
}
