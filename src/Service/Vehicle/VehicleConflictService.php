<?php

namespace App\Service\Vehicle;

use App\Entity\Vehicle\Vehicle;
use App\Entity\Vehicle\VehicleOccupation;
use App\Repository\Booking\BookingStatusRepository;
use App\Repository\Vehicle\VehicleOccupationRepository;
use DateTime;
use Doctrine\ORM\EntityManagerInterface;

class VehicleConflictService
{
    private $vehicleOccupationRepository;
    private $bookingStatusRepository;
    private $entityManager;

    public function __construct(
        VehicleOccupationRepository $vehicleOccupationRepository,
        BookingStatusRepository $bookingStatusRepository,
        EntityManagerInterface $entityManager
    ) {
        $this->vehicleOccupationRepository = $vehicleOccupationRepository;
        $this->bookingStatusRepository = $bookingStatusRepository;
        $this->entityManager = $entityManager;
    }

    /**
     * Récupère les occupations futures qui entrent en conflit
     */
    public function getFutureOccupations(Vehicle $vehicle, DateTime $startDate, ?string $excludeBookingReference = null): array
    {
        $conflicts = [];
        
        foreach ($vehicle->getVehicleOccupations() as $occupation) {
            // Exclure la réservation actuelle si elle existe
            if ($excludeBookingReference && $occupation->getBookingReference() === $excludeBookingReference) {
                continue;
            }

            // Vérifier si la réservation est annulée ou rejetée
            $bookingStatus = $this->bookingStatusRepository->findOneBy(['bookingReference' => $occupation->getBookingReference()]);
            if ($bookingStatus && in_array($bookingStatus->getStatus(), ['canceled', 'declined'])) {
                continue;
            }

            // Si l'occupation commence après le début de la réservation
            if ($occupation->getStartDate() > $startDate) {
                $conflicts[] = $occupation;
            }
        }

        return $conflicts;
    }

    /**
     * Désattribue le véhicule de toutes les occupations futures
     */
    public function unassignVehicleFromFutureOccupations(Vehicle $vehicle, ?DateTime $startDate, ?string $excludeBookingReference = null): bool
    {
        $futureOccupations = $this->getFutureOccupations($vehicle, $startDate, $excludeBookingReference);

        foreach ($futureOccupations as $occupation) {
            $this->entityManager->remove($occupation);
        }

        return count($futureOccupations) > 0;
    }
}
