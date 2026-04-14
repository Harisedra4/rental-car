<?php

namespace App\Validator\Constraints;

use DateTime;
use DateTimeInterface;
use InvalidArgumentException;
use Symfony\Component\Validator\Constraint;
use Symfony\Component\Validator\ConstraintValidator;
use Symfony\Component\PropertyAccess\PropertyAccess;

class MinimumDateDifferenceValidator extends ConstraintValidator
{
    public function validate($object, Constraint $constraint)
    {
        if (!$constraint->startField || !$constraint->endField) {
            throw new InvalidArgumentException('The startField and endField options are required for the MinimumDateDifference constraint.');
        }

        $accessor = PropertyAccess::createPropertyAccessor();
        $start = $accessor->getValue($object, $constraint->startField);
        $end = $accessor->getValue($object, $constraint->endField);

        if ($start === null || $end === null) {
            return; // Let other constraints handle NotNull
        }

        if (!$start instanceof DateTimeInterface || !$end instanceof DateTimeInterface) {
            return; // Skip validation if not date objects
        }

        // Calculate the difference in days
        // Convert to DateTime if needed (compatible with PHP < 8.0)
        if ($start instanceof DateTime) {
            $startDate = $start;
        } else {
            $startDate = new DateTime($start->format('Y-m-d H:i:s'));
        }

        if ($end instanceof DateTime) {
            $endDate = $end;
        } else {
            $endDate = new DateTime($end->format('Y-m-d H:i:s'));
        }

        $interval = $startDate->diff($endDate);
        $daysDifference = $interval->days;

        // Check if the difference is at least minDays
        if ($daysDifference < $constraint->minDays) {
            $this->context->buildViolation($constraint->message)
                ->setParameter('{{ startField }}', $constraint->startField)
                ->setParameter('{{ endField }}', $constraint->endField)
                ->setParameter('{{ minDays }}', $constraint->minDays)
                ->atPath($constraint->endField)
                ->addViolation();
        }
    }
}