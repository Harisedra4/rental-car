<?php

namespace App\Service\Booking\Regular;

use App\Legacy\Entity\Booking\Booking as LegacyBooking;
use App\Wp\Entity\IdriveCarRentalItems;
use Doctrine\Persistence\ManagerRegistry;

class VehicleTypeService
{
    /**
     * @var ManagerRegistry
     */
    private $registry;

    public function __construct(ManagerRegistry $registry)
    {
        $this->registry = $registry;
    }

    /**
     * Récupère les types de véhicules pour une liste de réservations
     *
     * @param array $bookingReferences
     * @param array<LegacyBooking> $bookings
     * @return array Mapping [bookingReference => IdriveCarRentalItems]
     */
    public function getVehicleTypes(array $bookingReferences, array $bookings): array
    {
        $bookingVehicleTypes = [];

        if (empty($bookingReferences) || empty($bookings)) {
            return $bookingVehicleTypes;
        }

        // Créer un mapping bookingReference => itemSku
        $bookingVehTypeSkuByRef = [];
        foreach ($bookings as $booking) {
            /** @var LegacyBooking $booking */
            if ($booking->getCar()) {
                $reference = $booking->getBookingReference()->getCode();
                $itemSku = $booking->getCar()->getCarReference()->getCode();
                $bookingVehTypeSkuByRef[$reference] = $itemSku;
            }
        }

        // Récupérer tous les SKUs uniques
        $uniqueSkus = array_unique(array_values($bookingVehTypeSkuByRef));

        if (empty($uniqueSkus)) {
            return $bookingVehicleTypes;
        }

        // Récupérer tous les vehicle types en une seule requête
        $wpEntityManager = $this->registry->getManager('wp');
        $vehicleTypes = $wpEntityManager->getRepository(IdriveCarRentalItems::class)
            ->findBy(['itemSku' => $uniqueSkus]);

        // Créer un mapping itemSku => IdriveCarRentalItems
        $vehicleTypesBySku = [];
        foreach ($vehicleTypes as $vehicleType) {
            /** @var IdriveCarRentalItems $vehicleType */
            $vehicleTypesBySku[$vehicleType->getItemSku()] = $vehicleType;
        }

        // Créer le mapping final bookingReference => IdriveCarRentalItems
        foreach ($bookingVehTypeSkuByRef as $reference => $itemSku) {
            if (isset($vehicleTypesBySku[$itemSku])) {
                $bookingVehicleTypes[$reference] = $vehicleTypesBySku[$itemSku];
            }
        }

        return $bookingVehicleTypes;
    }
}