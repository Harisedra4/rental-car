<?php

namespace App\Subscriber;

use App\Entity\Booking\Booking;
use App\Entity\Booking\ManualBooking;
use App\Entity\Vehicle\Vehicle;
use App\Entity\Vehicle\VehicleOccupation;
use App\Repository\Vehicle\VehicleOccupationRepository;
use App\Service\Vehicle\VehicleAssignmentContext;
use App\Service\Vehicle\VehicleConflictService;
use Doctrine\Bundle\DoctrineBundle\EventSubscriber\EventSubscriberInterface;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\Event\LifecycleEventArgs;
use Doctrine\ORM\Event\PrePersistEventArgs;
use Doctrine\ORM\Event\PreRemoveEventArgs;
use Doctrine\ORM\Event\PreUpdateEventArgs;
use Doctrine\ORM\Events;
use Psr\Log\LoggerInterface;

/**
 * Event Subscriber pour gérer automatiquement les conflits de véhicules
 * lors des modifications d'occupation de véhicules
 */
class VehicleOccupationSubscriber implements EventSubscriberInterface
{
    private $vehicleConflictService;
    private $vehicleOccupationRepository;
    private $entityManager;
    private $logger;
    private $assignmentContext;

    public function __construct(
        VehicleConflictService      $vehicleConflictService,
        VehicleOccupationRepository $vehicleOccupationRepository,
        EntityManagerInterface      $entityManager,
        LoggerInterface             $logger,
        VehicleAssignmentContext    $assignmentContext
    )
    {
        $this->vehicleConflictService = $vehicleConflictService;
        $this->vehicleOccupationRepository = $vehicleOccupationRepository;
        $this->entityManager = $entityManager;
        $this->logger = $logger;
        $this->assignmentContext = $assignmentContext;
    }

    /**
     * {@inheritdoc}
     */
    public function getSubscribedEvents(): array
    {
        return [
            Events::prePersist,
            Events::preUpdate,
            Events::preRemove,
        ];
    }

    /**
     * Gère les modifications d'entités liées aux réservations
     */
    public function preUpdate(PreUpdateEventArgs $args): void
    {
        $entity = $args->getObject();

        // 1. Gestion des VehicleOccupation (changement de véhicule)
        if ($entity instanceof VehicleOccupation) {
            $this->handleVehicleOccupationUpdate($entity, $args);
        }

        // 2. Gestion des ManualBooking (changement de dates pickup/return)
        if ($entity instanceof ManualBooking) {
            $vehicleOccupation = $this->handleManualBookingUpdate($entity, $args);
            if ($vehicleOccupation) {
                // Update the vehicle occupation dates
                $vehicleOccupation->setStartDate($entity->getPickupDate());
                $vehicleOccupation->setEndDate($entity->getReturnDate());
                $this->entityManager->persist($vehicleOccupation);
            }
        }

        // 3. Gestion des Booking (changement de dates via Pickup/Returns)
        if ($entity instanceof Booking) {
            $this->handleBookingUpdate($entity, $args);
        }
    }

    /**
     * Gère la création d'une nouvelle occupation de véhicule
     */
    public function prePersist(PrePersistEventArgs $args): void
    {
        $entity = $args->getObject();

        if (!$entity instanceof VehicleOccupation) {
            return;
        }

        // Attribution d'un véhicule à un nouveau booking
        if ($entity->getVehicle()) {
            $this->handleNewVehicleAssignment($entity);
        }
    }

    /**
     * Gère la suppression d'occupation de véhicules
     */
    public function preRemove(PreRemoveEventArgs $args): void
    {
        $entity = $args->getObject();

        if (!$entity instanceof VehicleOccupation) {
            return;
        }

        $userChoice = $this->assignmentContext->getUserChoice($entity->getBookingReference()) ?? 'unassign';

        if ($userChoice !== 'maintain') {
            // 3. Désattribution du véhicule au futur booking
            if ($entity->getVehicle()) {
                $this->handleVehicleUnassignment($entity);
            }
        }
    }

    /**
     * Gère les modifications de VehicleOccupation (changement de véhicule)
     */
    private function handleVehicleOccupationUpdate(VehicleOccupation $entity, PreUpdateEventArgs $args): void
    {
        $this->logger->info('VehicleOccupation preUpdate triggered', [
            'bookingReference' => $entity->getBookingReference(),
            'vehicle' => $entity->getVehicle() ? $entity->getVehicle()->getId() : null,
        ]);

        // Changement de véhicule
        if ($args->hasChangedField('vehicle')) {
            $this->handleVehicleChange($entity, $args);
        }
    }

    /**
     * Gère les modifications de ManualBooking (changement de dates pickup/return)
     */
    private function handleManualBookingUpdate(ManualBooking $entity, PreUpdateEventArgs $args): ?VehicleOccupation
    {
        // Vérifier si les dates de pickup ou return ont changé
        $pickupDateChanged = $args->hasChangedField('pickupDate');
        $returnDateChanged = $args->hasChangedField('returnDate');

        if (!$pickupDateChanged && !$returnDateChanged) {
            return null; // No date changes, nothing to do
        }

        $this->logger->info('ManualBooking date change detected', [
            'bookingReference' => $entity->getReference(),
            'pickupDateChanged' => $pickupDateChanged,
            'returnDateChanged' => $returnDateChanged,
        ]);

        // Trouver l'occupation de véhicule correspondante
        $vehicleOccupation = $this->vehicleOccupationRepository->findOneBy([
            'bookingReference' => $entity->getReference()
        ]);

        if (!$vehicleOccupation || !$vehicleOccupation->getVehicle()) {
            return null; // No vehicle assigned, nothing to do
        }

        $vehicle = $vehicleOccupation->getVehicle();
        $isCheckedOut = in_array($entity->getBookingStatus()->getStatus(), ['checked out', 'checked in']);

        // Get user context from modal
        $changeType = $this->assignmentContext->getChangeType($entity->getReference());
        $userChoice = $this->assignmentContext->getUserChoice($entity->getReference());
        $shouldUnassignCurrent = $this->assignmentContext->shouldUnassignCurrentBooking($entity->getReference());

        $this->logger->info('Assignment context', [
            'bookingReference' => $entity->getReference(),
            'changeType' => $changeType,
            'userChoice' => $userChoice,
            'shouldUnassignCurrent' => $shouldUnassignCurrent,
        ]);

        // VALIDATION: Pickup date cannot be changed if booking is checked out
        if ($pickupDateChanged && $isCheckedOut) {
            $this->logger->error('Attempt to change pickup date on checked out booking', [
                'bookingReference' => $entity->getReference(),
            ]);

            throw new \RuntimeException(
                'Cannot modify pickup date for a booking that has already been checked out. ' .
                'The vehicle has already been picked up by the customer.'
            );
        }

        // NEW: Handle pickup date changes with past overlap
        // If pickup changed and has overlap with past, unassign current booking
        if ($shouldUnassignCurrent) {
            $this->logger->info('Pickup date change with past overlap detected - unassigning current booking', [
                'bookingReference' => $entity->getReference(),
                'vehicle' => $vehicle->getId(),
            ]);

            // Handle future bookings based on user choice (independent of return date check)
            if ($userChoice === 'unassign') {
                $this->logger->info('Also unassigning future bookings (user choice)', [
                    'bookingReference' => $entity->getReference(),
                ]);

                $this->vehicleConflictService->unassignVehicleFromFutureOccupations(
                    $vehicle,
                    $vehicleOccupation->getEndDate(),
                    $entity->getReference()
                );
            } else {
                $this->logger->info('Maintaining future bookings (user choice)', [
                    'bookingReference' => $entity->getReference(),
                ]);
            }

            // Unassign the current booking (remove the occupation record)
            // Don't process return date logic since current booking is unassigned
            $this->entityManager->remove($vehicleOccupation);

            return null;
        }

        // Pickup Date changed only (no past overlap, not checked out)
        if ($pickupDateChanged && !$returnDateChanged && !$isCheckedOut && !$shouldUnassignCurrent) {
            $this->logger->info('Pickup date only changed (no past overlap, not checked out)', [
                'bookingReference' => $entity->getReference(),
                'userChoice' => $userChoice,
            ]);

            // Handle future bookings based on user choice
            if ($userChoice === 'unassign') {
                $this->logger->info('Unassigning future bookings (user choice)', [
                    'bookingReference' => $entity->getReference(),
                ]);

                $this->vehicleConflictService->unassignVehicleFromFutureOccupations(
                    $vehicle,
                    $vehicleOccupation->getEndDate(),
                    $entity->getReference()
                );
            } else if ($userChoice === 'maintain') {
                $this->logger->info('Maintaining future bookings (user choice)', [
                    'bookingReference' => $entity->getReference(),
                ]);
            }

            return $vehicleOccupation;
        }

        if ($returnDateChanged && $isCheckedOut) {
            $this->logger->info('Return date changed (checked out), checking future bookings', [
                'bookingReference' => $entity->getReference(),
            ]);

            // Only unassign future bookings if user chose to
            if ($userChoice === 'unassign') {
                $this->logger->info('User chose to unassign future bookings', [
                    'bookingReference' => $entity->getReference(),
                ]);

                $this->vehicleConflictService->unassignVehicleFromFutureOccupations(
                    $vehicle,
                    $vehicleOccupation->getEndDate(), // Use current (old) end date
                    $entity->getReference()
                );
            } else if ($userChoice === 'maintain') {
                $this->logger->info('User chose to maintain future bookings', [
                    'bookingReference' => $entity->getReference(),
                ]);
            }

            return $vehicleOccupation;
        }

        // Return Date changed, NOT checked out
        if ($returnDateChanged && !$isCheckedOut) {
            $this->logger->info('Return date changed (not checked out), user choice: ' . ($userChoice ?? 'none'), [
                'bookingReference' => $entity->getReference(),
            ]);

            // If user chose to maintain, only update dates
            if ($userChoice === 'maintain') {
                $this->logger->info('User chose to maintain future bookings, only updating dates', [
                    'bookingReference' => $entity->getReference(),
                ]);

                return $vehicleOccupation;
            }

            // If user chose to unassign or no choice, unassign future bookings
            $this->logger->info('Unassigning future bookings', [
                'bookingReference' => $entity->getReference(),
                'userChoice' => $userChoice ?? 'default',
            ]);

            $this->vehicleConflictService->unassignVehicleFromFutureOccupations(
                $vehicle,
                $vehicleOccupation->getEndDate(), // Use current (old) end date
                $entity->getReference()
            );

            return $vehicleOccupation;
        }

        // Both dates changed - handle based on changeType
        if ($pickupDateChanged && $returnDateChanged) {
            $this->logger->info('Both dates changed, changeType: ' . ($changeType ?? 'unknown'), [
                'bookingReference' => $entity->getReference(),
                'isCheckedOut' => $isCheckedOut,
            ]);

            // The logic above should have handled this case
            // If we reach here, it means we need to check the changeType context
            if ($changeType === 'both') {
                // Already handled by the sections above
                $this->logger->info('Both dates changed - already processed by pickup/return logic', [
                    'bookingReference' => $entity->getReference(),
                ]);
            }

            return $vehicleOccupation;
        }

        return $vehicleOccupation;
    }

    /**
     * Gère les modifications de Booking (changement de dates via Pickup/Returns)
     */
    private function handleBookingUpdate(Booking $entity, PreUpdateEventArgs $args): void
    {
        // Note: Les dates sont stockées dans Pickup/Returns, pas directement dans Booking
        // Cette méthode est préparée pour le futur si nécessaire
        $this->logger->debug('Booking preUpdate triggered', [
            'bookingReference' => $entity->getReference(),
        ]);
    }

    /**
     * Gère le changement de véhicule
     */
    private function handleVehicleChange(VehicleOccupation $entity, PreUpdateEventArgs $args): void
    {
        /** @var Vehicle $oldVehicle */
        $oldVehicle = $args->getOldValue('vehicle');
        /** @var Vehicle $newVehicle */
        $newVehicle = $args->getNewValue('vehicle');

        // Si on change de véhicule (pas juste attribution initiale)
        if ($oldVehicle && $newVehicle && $oldVehicle->getId() !== $newVehicle->getId()) {
            $this->logger->info('Vehicle change detected', [
                'bookingReference' => $entity->getBookingReference(),
                'oldVehicle' => $oldVehicle->getId(),
                'newVehicle' => $newVehicle->getId(),
            ]);

            // Désattribuer l'ancien véhicule de ses futures occupations (toujours)
            $this->unassignVehicle($oldVehicle, $entity, false);

            // Désattribuer le nouveau véhicule de ses futures occupations (respecte le choix utilisateur)
            $this->unassignVehicle($newVehicle, $entity, true);
        } elseif (!$oldVehicle && $newVehicle) {
            // Attribution initiale d'un véhicule (respecte le choix utilisateur)
            $this->logger->info('Initial vehicle assignment', [
                'bookingReference' => $entity->getBookingReference(),
                'vehicle' => $newVehicle->getId(),
            ]);

            $this->unassignVehicle($newVehicle, $entity, true);
        }
    }

    /**
     * Gère l'attribution d'un véhicule à un nouveau booking
     */
    private function handleNewVehicleAssignment(VehicleOccupation $entity): void
    {
        $vehicle = $entity->getVehicle();

        if (!$vehicle) {
            return;
        }

        $this->logger->info('New vehicle assignment detected', [
            'bookingReference' => $entity->getBookingReference(),
            'vehicle' => $vehicle->getId(),
        ]);

        // Respecte le choix utilisateur
        $this->unassignVehicle($vehicle, $entity, true);
    }

    /**
     * Désattribue un véhicule de ses futures occupations
     *
     * @param Vehicle $vehicle Le véhicule à désattribuer
     * @param VehicleOccupation $entity L'occupation actuelle
     * @param bool $respectUserChoice Si true, respecte le choix de l'utilisateur (maintain/unassign)
     */
    private function unassignVehicle(Vehicle $vehicle, VehicleOccupation $entity, bool $respectUserChoice): void
    {
        // Si on doit respecter le choix utilisateur
        if ($respectUserChoice) {
            $userChoice = $this->assignmentContext->getUserChoice($entity->getBookingReference());

            // Si l'utilisateur a choisi de maintenir les futures réservations, ne pas désattribuer
            if ($userChoice === 'maintain') {
                $this->logger->info('User chose to maintain future bookings, skipping unassignment', [
                    'bookingReference' => $entity->getBookingReference(),
                    'vehicle' => $vehicle->getId(),
                ]);
                return;
            }

            $this->logger->info('Unassigning vehicle from future occupations', [
                'bookingReference' => $entity->getBookingReference(),
                'vehicle' => $vehicle->getId(),
                'userChoice' => $userChoice ?? 'default',
            ]);
        } else {
            // Désattribution obligatoire (changement de véhicule)
            $this->logger->info('Unassigning vehicle from future occupations (mandatory)', [
                'bookingReference' => $entity->getBookingReference(),
                'vehicle' => $vehicle->getId(),
            ]);
        }

        // Désattribuer le véhicule de ses futures occupations
        $this->vehicleConflictService->unassignVehicleFromFutureOccupations(
            $vehicle,
            $entity->getStartDate(),
            $entity->getBookingReference()
        );
    }

    /**
     * Gère la désattribution d'un véhicule
     */
    private function handleVehicleUnassignment(VehicleOccupation $entity): void
    {
        $vehicle = $entity->getVehicle();

        if (!$vehicle) {
            return;
        }

        $this->logger->info('Vehicle unassignment detected', [
            'bookingReference' => $entity->getBookingReference(),
            'vehicle' => $vehicle->getId(),
        ]);

        // Désattribuer le véhicule de ses futures occupations (toujours)
        $this->vehicleConflictService->unassignVehicleFromFutureOccupations(
            $vehicle,
            $entity->getStartDate(),
            $entity->getBookingReference()
        );
    }
}
