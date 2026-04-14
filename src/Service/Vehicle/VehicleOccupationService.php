<?php

namespace App\Service\Vehicle;

use App\Entity\Vehicle\Vehicle;
use App\Entity\Vehicle\VehicleOccupation;
use Doctrine\ORM\EntityManagerInterface;

class VehicleOccupationService
{
    /**
     * @var EntityManagerInterface
     */
    private $entityManager;

    public function __construct(EntityManagerInterface $entityManager)
    {
        $this->entityManager = $entityManager;

    }

    public function unassignVehicleForForwardBooking(?VehicleOccupation $vehicleOccupation): void
    {
        $vehicle = $vehicleOccupation->getVehicle();

        $forwardVehicleOccupations = $vehicle->getVehicleOccupations()->filter(function (VehicleOccupation $item) use ($vehicleOccupation) {
            return $vehicleOccupation->getId() !== $item->getId() && $item->getStartDate() > $vehicleOccupation->getStartDate();
        });

        foreach ($forwardVehicleOccupations as $forwardVehicleOccupation) {
            $this->entityManager->remove($forwardVehicleOccupation);
        }

        $this->entityManager->flush();
    }
}