<?php

namespace App\Validator\Constraints;

use Symfony\Component\Validator\Constraint;
use Symfony\Component\Validator\ConstraintValidator;
use Symfony\Component\PropertyAccess\PropertyAccess;

class DateRangeValidator extends ConstraintValidator
{
    public function validate($object, Constraint $constraint)
    {
        if (!$constraint->startField || !$constraint->endField) {
            throw new \InvalidArgumentException('Les options startField et endField sont obligatoires pour la contrainte DateRange.');
        }

        $accessor = PropertyAccess::createPropertyAccessor();
        $start = $accessor->getValue($object, $constraint->startField);
        $end = $accessor->getValue($object, $constraint->endField);

        if ($start === null || $end === null) {
            return; // Laisse d'autres contraintes gérer le NotNull
        }

        if ($constraint->strict) {
            $isValid = $end > $start;
        } else {
            $isValid = $end >= $start;
        }

        if (!$isValid) {
            $this->context->buildViolation($constraint->message)
                ->setParameter('{{ startField }}', $constraint->startField)
                ->setParameter('{{ endField }}', $constraint->endField)
                ->atPath($constraint->endField)
                ->addViolation();
        }
    }
} 