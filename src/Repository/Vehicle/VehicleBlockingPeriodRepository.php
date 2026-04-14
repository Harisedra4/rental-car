<?php

namespace App\Repository\Vehicle;

use App\Entity\Vehicle\VehicleBlockingPeriod;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\OptimisticLockException;
use Doctrine\ORM\ORMException;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<VehicleBlockingPeriod>
 *
 * @method VehicleBlockingPeriod|null find($id, $lockMode = null, $lockVersion = null)
 * @method VehicleBlockingPeriod|null findOneBy(array $criteria, array $orderBy = null)
 * @method VehicleBlockingPeriod[]    findAll()
 * @method VehicleBlockingPeriod[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class VehicleBlockingPeriodRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, VehicleBlockingPeriod::class);
    }

    /**
     * @throws ORMException
     * @throws OptimisticLockException
     */
    public function add(VehicleBlockingPeriod $entity, bool $flush = true): void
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
    public function remove(VehicleBlockingPeriod $entity, bool $flush = true): void
    {
        $this->_em->remove($entity);
        if ($flush) {
            $this->_em->flush();
        }
    }

    /**
     * Trouve les périodes de blocage actives pour un véhicule
     */
    public function findActiveBlockingPeriodsForVehicle($vehicleId): array
    {
        $now = new \DateTime();
        
        return $this->createQueryBuilder('vbp')
            ->andWhere('vbp.vehicle = :vehicleId')
            ->andWhere('vbp.endDate >= :now')
            ->setParameter('vehicleId', $vehicleId)
            ->setParameter('now', $now)
            ->orderBy('vbp.startDate', 'ASC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Compte le nombre de périodes de blocage qui chevauchent avec une période donnée
     * 
     * @param object $vehicle
     * @param \DateTime $startDate
     * @param \DateTime $endDate
     * @param int|null $excludeId ID de la période à exclure (pour les modifications)
     * @return int
     */
    public function countOverlappingBlockingPeriods($vehicle, \DateTime $startDate, \DateTime $endDate, ?int $excludeId = null): int
    {
        $qb = $this->createQueryBuilder('bp');
        $expr = $qb->expr();

        $qb->select('COUNT(bp.id)')
            ->where('bp.vehicle = :vehicle')
            ->andWhere(
                $expr->andX(
                    $expr->lt('bp.startDate', ':endDate'),
                    $expr->gt('bp.endDate', ':startDate')
                )
            )
            ->setParameter('vehicle', $vehicle)
            ->setParameter('startDate', $startDate)
            ->setParameter('endDate', $endDate);

        // Si c'est une modification, exclure la période actuelle
        if ($excludeId) {
            $qb->andWhere('bp.id != :excludeId')
                ->setParameter('excludeId', $excludeId);
        }

        return $qb->getQuery()->getSingleScalarResult();
    }
} 