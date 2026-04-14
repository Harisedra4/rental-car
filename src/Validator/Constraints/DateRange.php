<?php

namespace App\Validator\Constraints;

use Symfony\Component\Validator\Constraint;

/**
 * @Annotation
 */
class DateRange extends Constraint
{
    public $message = 'La valeur de "{{ endField }}" doit être supérieure à celle de "{{ startField }}".';
    public $startField;
    public $endField;
    public $strict = true;

    public function getRequiredOptions(): array
    {
        return ['startField', 'endField'];
    }

    public function getDefaultOption(): string
    {
        return 'endField';
    }

    public function getTargets(): string
    {
        return self::CLASS_CONSTRAINT;
    }
}