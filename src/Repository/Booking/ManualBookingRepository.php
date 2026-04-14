<?php

namespace App\Repository\Booking;

use App\Constant\BookingStatus;
use App\Entity\Booking\ManualBooking;
use App\Model\Pagination\PaginatableInterface;
use App\Repository\PaginationTrait;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\OptimisticLockException;
use Doctrine\ORM\ORMException;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<ManualBooking>
 *
 * @method ManualBooking|null find($id, $lockMode = null, $lockVersion = null)
 * @method ManualBooking|null findOneBy(array $criteria, array $orderBy = null)
 * @method ManualBooking[]    findAll()
 * @method ManualBooking[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class ManualBookingRepository extends ServiceEntityRepository implements PaginatableInterface
{
    use PaginationTrait;

    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, ManualBooking::class);
    }

    /**
     * @throws ORMException
     * @throws OptimisticLockException
     */
    public function add(ManualBooking $entity, bool $flush = true): void
    {
        $this->_em->persist($entity);
        if ($flush) {
            $this->_em->flush();
        }
    }

    /**
     * @throws ORMException
     * @throws OptimisticLockException
     */
    public function remove(ManualBooking $entity, bool $flush = true): void
    {
        $this->_em->remove($entity);
        if ($flush) {
            $this->_em->flush();
        }
    }

    /**
     * Pickup dont la date/heure tombe dans la fenêtre du jour d'événement [windowStart, windowEnd]
     * (batch calendaire J+N), statut valide, rappel pas encore envoyé.
     *
     * @return ManualBooking[]
     */
    public function findBookingsNeedingPickupReminder(\DateTimeInterface $windowStart, \DateTimeInterface $windowEnd): array
    {
        return $this->createQueryBuilder('mb')
            ->leftJoin('mb.bookingStatus', 'bs')
            ->where('mb.pickupDate >= :windowStart')
            ->andWhere('mb.pickupDate <= :windowEnd')
            ->andWhere('mb.pickupReminderSentAt IS NULL')
            ->andWhere('mb.pickupDate IS NOT NULL')
            ->andWhere('(bs.id IS NOT NULL AND bs.status NOT IN (:notAllowedStatuses))')
            ->andWhere('mb.renter IS NOT NULL')
            ->setParameter('windowStart', $windowStart)
            ->setParameter('windowEnd', $windowEnd)
            ->setParameter('notAllowedStatuses', [
                BookingStatus::STATUS_CANCELED, 
                BookingStatus::STATUS_DECLINED, 
                BookingStatus::STATUS_CLOSED,
                 BookingStatus::STATUS_COMPLETED,
                 BookingStatus::STATUS_PENDING,
                 BookingStatus::STATUS_BLOCKED,
                 ])
            ->getQuery()
            ->getResult();
    }

    /**
     * Retour dont la date tombe dans [windowStart, windowEnd], véhicule déjà sorti (pickup <= runAt),
     * rappel retour pas encore envoyé.
     *
     * @return ManualBooking[]
     */
    public function findBookingsNeedingReturnReminder(
        \DateTimeInterface $windowStart,
        \DateTimeInterface $windowEnd,
        \DateTimeInterface $runAt
    ): array {
        return $this->createQueryBuilder('mb')
            ->leftJoin('mb.bookingStatus', 'bs')
            ->where('mb.returnDate >= :windowStart')
            ->andWhere('mb.returnDate <= :windowEnd')
            ->andWhere('mb.returnReminderSentAt IS NULL')
            ->andWhere('mb.returnDate IS NOT NULL')
            ->andWhere('mb.pickupDate IS NOT NULL')
            ->andWhere('mb.pickupDate <= :runAt')
            ->andWhere('(bs.id IS NOT NULL AND bs.status NOT IN (:notAllowedStatuses))')
            ->andWhere('mb.renter IS NOT NULL')
            ->setParameter('windowStart', $windowStart)
            ->setParameter('windowEnd', $windowEnd)
            ->setParameter('runAt', $runAt)
            ->setParameter('notAllowedStatuses', [
                BookingStatus::STATUS_CANCELED, 
                BookingStatus::STATUS_DECLINED, 
                BookingStatus::STATUS_CLOSED,
                 BookingStatus::STATUS_COMPLETED,
                 BookingStatus::STATUS_PENDING,
                 BookingStatus::STATUS_BLOCKED,
                 ])
            ->getQuery()
            ->getResult();
    }
}
