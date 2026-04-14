<?php

namespace App\Validator\Constraints;

use App\Entity\Vehicle\VehicleBlockingPeriod;
use App\Repository\Vehicle\VehicleBlockingPeriodRepository;
use App\Repository\Vehicle\VehicleOccupationRepository;
use Symfony\Component\Validator\Constraint;
use Symfony\Component\Validator\ConstraintValidator;

class VehicleAvailabilityValidator extends ConstraintValidator
{
    private $vehicleOccupationRepository;
    private $vehicleBlockingPeriodRepository;

    public function __construct(
        VehicleOccupationRepository $vehicleOccupationRepository,
        VehicleBlockingPeriodRepository $vehicleBlockingPeriodRepository
    ) {
        $this->vehicleOccupationRepository = $vehicleOccupationRepository;
        $this->vehicleBlockingPeriodRepository = $vehicleBlockingPeriodRepository;
    }

    public function validate($value, Constraint $constraint)
    {
        if (!$value instanceof VehicleBlockingPeriod || !$constraint instanceof VehicleAvailability) {
            return;
        }

        $vehicle = $value->getVehicle();
        $startDate = $value->getStartDate();
        $endDate = $value->getEndDate();

        if (!$vehicle || !$startDate || !$endDate) {
            return;
        }

        // Vérifier s'il y a des occupations qui chevauchent
        $occupationCount = $this->vehicleOccupationRepository->countOverlappingOccupations(
            $vehicle,
            $startDate,
            $endDate
        );

        if ($occupationCount > 0) {
            $this->context->buildViolation($constraint->message . ' There are conflicting occupations.')
                ->atPath('startDate')
                ->addViolation();
            return;
        }

        // Vérifier les autres périodes de blocage qui chevauchent (exclure la période actuelle si c'est une modification)
        $blockingCount = $this->vehicleBlockingPeriodRepository->countOverlappingBlockingPeriods(
            $vehicle,
            $startDate,
            $endDate,
            $value->getId()
        );

        if ($blockingCount > 0) {
            $this->context->buildViolation($constraint->message . ' There are conflicting blocking periods.')
                ->atPath('startDate')
                ->addViolation();
        }
    }
}
