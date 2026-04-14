<?php

namespace App\Repository\Vehicle;

use App\Entity\Booking\BookingStatus;
use App\Entity\Vehicle\VehicleOccupation;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\OptimisticLockException;
use Doctrine\ORM\ORMException;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<VehicleOccupation>
 *
 * @method VehicleOccupation|null find($id, $lockMode = null, $lockVersion = null)
 * @method VehicleOccupation|null findOneBy(array $criteria, array $orderBy = null)
 * @method VehicleOccupation[]    findAll()
 * @method VehicleOccupation[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class VehicleOccupationRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, VehicleOccupation::class);
    }

    /**
     * @throws ORMException
     * @throws OptimisticLockException
     */
    public function add(VehicleOccupation $entity, bool $flush = true): void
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
    public function remove(VehicleOccupation $entity, bool $flush = true): void
    {
        $this->_em->remove($entity);
        if ($flush) {
            $this->_em->flush();
        }
    }

    // /**
    //  * @return VehicleOccupation[] Returns an array of VehicleOccupation objects
    //  */
    /*
    public function findByExampleField($value)
    {
        return $this->createQueryBuilder('v')
            ->andWhere('v.exampleField = :val')
            ->setParameter('val', $value)
            ->orderBy('v.id', 'ASC')
            ->setMaxResults(10)
            ->getQuery()
            ->getResult()
        ;
    }
    */

    /*
    public function findOneBySomeField($value): ?VehicleOccupation
    {
        return $this->createQueryBuilder('v')
            ->andWhere('v.exampleField = :val')
            ->setParameter('val', $value)
            ->getQuery()
            ->getOneOrNullResult()
        ;
    }
    */

    /**
     * @param array $bookingReferences
     * @return VehicleOccupation[]
     */
    public function findByBookingReferencesWithVehicle(array $bookingReferences): array
    {
        return $this->createQueryBuilder('vo')
            ->select('vo', 'v')
            ->leftJoin('vo.vehicle', 'v')
            ->where('vo.bookingReference IN (:bookingReferences)')
            ->setParameter('bookingReferences', $bookingReferences)
            ->getQuery()
            ->getResult();
    }

    /**
     * Compte le nombre d'occupations actives qui chevauchent avec une période donnée
     * 
     * @param object $vehicle
     * @param \DateTime $startDate
     * @param \DateTime $endDate
     * @return int
     */
    public function countOverlappingOccupations($vehicle, \DateTime $startDate, \DateTime $endDate): int
    {
        $qb = $this->createQueryBuilder('vo');
        $expr = $qb->expr();

        return $qb
            ->select('COUNT(vo.id)')
            ->leftJoin(BookingStatus::class, 'bs', 'WITH', 'bs.bookingReference = vo.bookingReference')
            ->where('vo.vehicle = :vehicle')
            ->andWhere(
                $expr->andX(
                    // L'occupation est active (pas annulée ou rejetée)
                    $expr->orX(
                        $expr->isNull('bs.status'),
                        $expr->notIn('bs.status', ':inactiveStatus')
                    ),
                    // L'occupation chevauche avec la période donnée
                    $expr->andX(
                        $expr->lt('vo.startDate', ':endDate'),
                        $expr->gt('vo.endDate', ':startDate')
                    )
                )
            )
            ->setParameter('vehicle', $vehicle)
            ->setParameter('startDate', $startDate)
            ->setParameter('endDate', $endDate)
            ->setParameter('inactiveStatus', ['canceled', 'declined'])
            ->getQuery()
            ->getSingleScalarResult();
    }
}
