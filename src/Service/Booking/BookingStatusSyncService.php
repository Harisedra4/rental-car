<?php

namespace App\Service\Booking;

use App\Constant\BookingStatus as BookingStatusConstant;
use App\Entity\Booking\BookingStatus;
use App\Legacy\Entity\Booking\Booking as LegacyBooking;
use App\Repository\Booking\BookingStatusRepository;
use Doctrine\ORM\EntityManagerInterface;
use Psr\Log\LoggerInterface;

/**
 * Service pour synchroniser et créer les BookingStatus pour les Regular Bookings
 * Implémente la stratégie de "Lazy Migration" : crée le BookingStatus à la volée
 * lors du premier accès au booking
 */
class BookingStatusSyncService
{
    private $entityManager;
    private $logger;
    /**
     * @var BookingStatusRepository
     */
    private $bookingStatusRepository;

    public function __construct(
        EntityManagerInterface $entityManager,
        LoggerInterface        $logger, BookingStatusRepository $bookingStatusRepository
    ) {
        $this->entityManager = $entityManager;
        $this->logger = $logger;
        $this->bookingStatusRepository = $bookingStatusRepository;
    }

    /**
     * @param string $reference
     * @param LegacyBooking $legacyBooking
     * @return BookingStatus
     */
    public function getOrCreateBookingStatus(
        string $reference,
        LegacyBooking $legacyBooking
    ): BookingStatus {
        $bookingStatus = $this->bookingStatusRepository->findOneBy(['bookingReference' => $reference]);

        if ($bookingStatus) {
            $hasChanged = $this->syncIfNeeded($bookingStatus, $legacyBooking);
            if ($hasChanged) {
                $this->entityManager->persist($bookingStatus);
                $this->entityManager->flush();
            }

            return $bookingStatus;
        }

        return $this->createBookingStatus($reference, $legacyBooking);
    }

    private function syncIfNeeded(
        BookingStatus $bookingStatus,
        LegacyBooking $legacyBooking
    ): bool {
        $currentStatus = $bookingStatus->getStatus();
        $newStatus = $this->calculateCurrentStatus($legacyBooking, $currentStatus);

        if ($newStatus !== $currentStatus) {
            $this->logger->info('Booking status sync', [
                'reference' => $bookingStatus->getBookingReference(),
                'old_status' => $currentStatus,
                'new_status' => $newStatus,
                'reason' => 'WordPress data changed'
            ]);

            $bookingStatus->setStatus($newStatus);
            return true;
        }

        return false;
    }

    /**
     * Crée un nouveau BookingStatus pour un Regular Booking
     *
     * @param string $reference
     * @param LegacyBooking $legacyBooking
     * @return BookingStatus
     */
    private function createBookingStatus(
        string $reference,
        LegacyBooking $legacyBooking
    ): BookingStatus {
        $bookingStatus = new BookingStatus();
        $bookingStatus->setBookingReference($reference);
        $bookingStatus->setBookingType('regular');

        $initialStatus = $this->calculateInitialStatus($legacyBooking);
        $bookingStatus->setStatus($initialStatus);

        $this->logger->info('Booking status created (lazy migration)', [
            'reference' => $reference,
            'status' => $initialStatus,
            'type' => 'regular'
        ]);

        $this->entityManager->persist($bookingStatus);
        $this->entityManager->flush();

        return $bookingStatus;
    }

    /**
     * Calcule le statut initial lors de la première migration (lazy)
     * Mapping : ancien statut calculé → nouveau statut stocké
     *
     * Priorités :
     * 1. blocked (si isBlock = true)
     * 2. cancelled (si isCancelled = true)
     * 3. completed (si returnDate < now)
     * 4. checked_out (si pickupDate < now et returnDate >= now)
     * 5. lapsed (si pickupDate < now - 7 jours et pas checked_out)
     * 6. pending (défaut pour bookings futurs)
     *
     * @param LegacyBooking $booking
     * @return string
     */
    private function calculateInitialStatus(LegacyBooking $booking): string
    {
        $now = new \DateTime();

        // 1. Priorité : Blocked
        if ($booking->isBlock()) {
            return BookingStatusConstant::STATUS_BLOCKED;
        }

        // 2. Cancelled
        if ($booking->isCancelled()) {
            return BookingStatusConstant::STATUS_CANCELED;
        }

        // 3. Completed (return date passée)
        if ($booking->getBookingReturn()->getDate() < $now) {
            return BookingStatusConstant::STATUS_COMPLETED;
        }

        // 4. Checked Out (pickup passé, return futur)
        if ($booking->getBookingPickup()->getDate() < $now
            && $booking->getBookingReturn()->getDate() >= $now) {
            return BookingStatusConstant::STATUS_CHECKED_OUT;
        }

        // 5. Lapsed (pickup très ancien sans checkout)
        $pickupDate = $booking->getBookingPickup()->getDate();
        if ($pickupDate < $now) {
            $daysSincePickup = $now->diff($pickupDate)->days;
            if ($daysSincePickup > 7) {
                return BookingStatusConstant::STATUS_LAPSED;
            }
        }

        // 6. Défaut : Pending (booking futur valide)
        // Note : Les anciens statuts "new" et "upcoming" deviennent "pending"
        return BookingStatusConstant::STATUS_PENDING;
    }

    /**
     * Calcule le statut actuel en tenant compte du statut existant
     * Utilisé lors de la synchronisation pour respecter les modifications manuelles
     *
     * Règles de synchronisation :
     * 1. Flags WordPress (isBlock, isCancelled) ont priorité absolue
     * 2. Statuts manuels (checked_out, checked_in) sont préservés sauf si dates dépassées
     * 3. Statuts automatiques (pending, completed) sont recalculés selon dates
     *
     * @param LegacyBooking $legacyBooking
     * @param string $currentStatus
     * @return string
     */
    private function calculateCurrentStatus(
        LegacyBooking $legacyBooking,
        string $currentStatus
    ): string {
        $now = new \DateTime();

        // Règle 1 : Flags WordPress ont priorité absolue
        if ($legacyBooking->isBlock()) {
            return BookingStatusConstant::STATUS_BLOCKED;
        }

        if ($legacyBooking->isCancelled()) {
            return BookingStatusConstant::STATUS_CANCELED;
        }

        // Règle 2 : Statuts manuels (checkout/checkin) sont préservés
        // car ils représentent une action effectuée par l'équipe
        if (in_array($currentStatus, [
            BookingStatusConstant::STATUS_CHECKED_OUT,
            BookingStatusConstant::STATUS_CHECKED_IN,
            BookingStatusConstant::STATUS_ACCEPTED
        ])) {
            // Exception : Si date retour passée depuis longtemps → completed
            if ($legacyBooking->getBookingReturn()->getDate() < $now) {
                $daysSinceReturn = $now->diff($legacyBooking->getBookingReturn()->getDate())->days;
                if ($daysSinceReturn > 1) {
                    return BookingStatusConstant::STATUS_COMPLETED;
                }
            }
            // Sinon préserver le statut actuel
            return $currentStatus;
        }

        // Règle 3 : Statuts automatiques → recalculer selon dates

        // Completed (return date passée)
        if ($legacyBooking->getBookingReturn()->getDate() < $now) {
            return BookingStatusConstant::STATUS_COMPLETED;
        }

        // Lapsed (pickup passé depuis longtemps, pas de checkout)
        $pickupDate = $legacyBooking->getBookingPickup()->getDate();
        $daysSincePickup = $now->diff($pickupDate)->days;
        if ($pickupDate < $now && $currentStatus !== BookingStatusConstant::STATUS_CHECKED_OUT) {
            if ($daysSincePickup > 7) {
                return BookingStatusConstant::STATUS_LAPSED;
            }
        }

        if ($currentStatus === BookingStatusConstant::STATUS_LAPSED && ($pickupDate > $now || ($daysSincePickup < 7 && $pickupDate < $now))) {
            return BookingStatusConstant::STATUS_PENDING;
        }

        // Pending (défaut)
        return BookingStatusConstant::STATUS_PENDING;
    }

    /**
     * Force une synchronisation complète (pour maintenance/debug)
     * Recalcule le statut sans tenir compte du statut actuel
     *
     * @param BookingStatus $bookingStatus
     * @param LegacyBooking $legacyBooking
     * @return void
     */
    public function forceSync(BookingStatus $bookingStatus, LegacyBooking $legacyBooking): void
    {
        $newStatus = $this->calculateInitialStatus($legacyBooking);

        $this->logger->warning('Booking status force sync', [
            'reference' => $bookingStatus->getBookingReference(),
            'old_status' => $bookingStatus->getStatus(),
            'new_status' => $newStatus
        ]);

        $bookingStatus->setStatus($newStatus);
        $this->entityManager->flush();
    }

    /**
     * @param array $bookingReferences
     * @param array<LegacyBooking> $bookings
     * @return array
     */
    public function getOrCreateManyBookingStatus(array $bookingReferences, array $bookings): array
    {
        $bookingStatuses = [];
        $bookingsByRef = [];
        foreach ($bookings as $booking) {
            $bookingsByRef[$booking->getBookingReference()->getCode()] = $booking;
        }
        if (empty($bookingReferences)) {
            return $bookingStatuses;
        }

        $existingStatuses = $this->bookingStatusRepository->findBy(['bookingReference' => $bookingReferences]);
        $existingRefs = [];

        foreach ($existingStatuses as $status) {
            $bookingStatuses[$status->getBookingReference()] = $status;
            $existingRefs[] = $status->getBookingReference();
        }

        $missingRefs = array_diff($bookingReferences, $existingRefs);
        foreach ($missingRefs as $ref) {
            $initialStatus = $this->calculateInitialStatus($bookingsByRef[$ref]);

            $newStatus = new BookingStatus();
            $newStatus->setBookingReference($ref)
                ->setBookingType('regular')
                ->setStatus($initialStatus);

            $this->entityManager->persist($newStatus);
            $bookingStatuses[$ref] = $newStatus;
        }

        $this->entityManager->flush();
        return $bookingStatuses;
    }
}