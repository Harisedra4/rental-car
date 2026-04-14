<?php

namespace App\Validator\Constraints;

use Symfony\Component\Validator\Constraint;

/**
 * @Annotation
 */
class VehicleAvailability extends Constraint
{
    public $message = 'The vehicle is not available for the selected period.';
    
    public function getTargets()
    {
        return self::CLASS_CONSTRAINT;
    }
}
