<?php

namespace App\EventListener;

use App\Entity\Vehicle\VehicleOccupation;
use App\Service\Vehicle\VehicleOccupationService;
use Doctrine\ORM\Event\PostPersistEventArgs;

class VehicleOccupationListener
{
    /**
     * @var VehicleOccupationService
     */
    private $vehicleOccupationService;

    public function __construct(VehicleOccupationService $vehicleOccupationService)
    {
        $this->vehicleOccupationService = $vehicleOccupationService;
    }

    public function postPersist(VehicleOccupation $vehicleOccupation, PostPersistEventArgs $args ): void
    {
        $this->vehicleOccupationService->unassignVehicleForForwardBooking($vehicleOccupation);
    }

}