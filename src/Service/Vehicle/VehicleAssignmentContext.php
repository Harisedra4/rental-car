<?php

namespace App\Service\Vehicle;

/**
 * Service pour stocker le contexte d'assignation de véhicule
 * Permet de passer des informations du formulaire au subscriber
 */
class VehicleAssignmentContext
{
    private $userChoice = null;
    private $bookingReference = null;
    private $changeType = null;
    private $hasPastOverlap = false;

    /**
     * Définit le choix de l'utilisateur pour la désattribution
     *
     * @param string $choice 'maintain' ou 'unassign'
     * @param string $bookingReference La référence de la réservation
     */
    public function setUserChoice(string $choice, string $bookingReference): void
    {
        $this->userChoice = $choice;
        $this->bookingReference = $bookingReference;
    }

    /**
     * Définit le type de changement de date
     *
     * @param string $changeType 'pickup', 'return', ou 'both'
     * @param string $bookingReference La référence de la réservation
     */
    public function setChangeType(string $changeType, string $bookingReference): void
    {
        $this->changeType = $changeType;
        $this->bookingReference = $bookingReference;
    }

    /**
     * Définit si un chevauchement avec le passé a été détecté
     *
     * @param bool $hasPastOverlap
     * @param string $bookingReference La référence de la réservation
     */
    public function setHasPastOverlap(bool $hasPastOverlap, string $bookingReference): void
    {
        $this->hasPastOverlap = $hasPastOverlap;
        $this->bookingReference = $bookingReference;
    }

    /**
     * Récupère le choix de l'utilisateur pour une réservation donnée
     *
     * @param string $bookingReference
     * @return string|null 'maintain', 'unassign' ou null si pas de choix
     */
    public function getUserChoice(string $bookingReference): ?string
    {
        if ($this->bookingReference === $bookingReference) {
            return $this->userChoice;
        }
        return null;
    }

    /**
     * Récupère le type de changement pour une réservation donnée
     *
     * @param string $bookingReference
     * @return string|null 'pickup', 'return', 'both' ou null
     */
    public function getChangeType(string $bookingReference): ?string
    {
        if ($this->bookingReference === $bookingReference) {
            return $this->changeType;
        }
        return null;
    }

    /**
     * Vérifie si un chevauchement avec le passé a été détecté
     *
     * @param string $bookingReference
     * @return bool
     */
    public function hasPastOverlap(string $bookingReference): bool
    {
        if ($this->bookingReference === $bookingReference) {
            return $this->hasPastOverlap;
        }
        return false;
    }

    /**
     * Vérifie si l'utilisateur a choisi de maintenir les futures réservations
     *
     * @param string $bookingReference
     * @return bool
     */
    public function shouldMaintainFutureBookings(string $bookingReference): bool
    {
        return $this->getUserChoice($bookingReference) === 'maintain';
    }

    /**
     * Vérifie si le changement de pickup nécessite une désattribution de la réservation courante
     *
     * @param string $bookingReference
     * @return bool
     */
    public function shouldUnassignCurrentBooking(string $bookingReference): bool
    {
        $changeType = $this->getChangeType($bookingReference);
        $hasPastOverlap = $this->hasPastOverlap($bookingReference);

        // Unassign current booking if pickup changed and has overlap with past
        return ($changeType === 'pickup' || $changeType === 'both') && $hasPastOverlap;
    }

    /**
     * Réinitialise le contexte
     */
    public function clear(): void
    {
        $this->userChoice = null;
        $this->bookingReference = null;
        $this->changeType = null;
        $this->hasPastOverlap = false;
    }
}