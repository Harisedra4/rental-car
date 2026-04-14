<?php

namespace App\Validator\Constraints;

use Symfony\Component\Validator\Constraint;

/**
 * @Annotation
 */
class MinimumDateDifference extends Constraint
{
    public $message = 'The "{{ endField }}" must be at least {{ minDays }} day(s) after "{{ startField }}".';
    public $startField;
    public $endField;
    public $minDays = 1;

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