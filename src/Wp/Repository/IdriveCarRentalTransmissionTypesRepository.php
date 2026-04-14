<?php

namespace App\Wp\Repository;

use App\Wp\Entity\IdriveCarRentalTransmissionTypes;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\OptimisticLockException;
use Doctrine\ORM\ORMException;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<IdriveCarRentalTransmissionTypes>
 *
 * @method IdriveCarRentalTransmissionTypes|null find($id, $lockMode = null, $lockVersion = null)
 * @method IdriveCarRentalTransmissionTypes|null findOneBy(array $criteria, array $orderBy = null)
 * @method IdriveCarRentalTransmissionTypes[]    findAll()
 * @method IdriveCarRentalTransmissionTypes[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class IdriveCarRentalTransmissionTypesRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, IdriveCarRentalTransmissionTypes::class);
    }

    /**
     * @throws ORMException
     * @throws OptimisticLockException
     */
    public function add(IdriveCarRentalTransmissionTypes $entity, bool $flush = true): void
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
    public function remove(IdriveCarRentalTransmissionTypes $entity, bool $flush = true): void
    {
        $this->_em->remove($entity);
        if ($flush) {
            $this->_em->flush();
        }
    }

    // /**
    //  * @return IdriveCarRentalTransmissionTypes[] Returns an array of IdriveCarRentalTransmissionTypes objects
    //  */
    /*
    public function findByExampleField($value)
    {
        return $this->createQueryBuilder('i')
            ->andWhere('i.exampleField = :val')
            ->setParameter('val', $value)
            ->orderBy('i.id', 'ASC')
            ->setMaxResults(10)
            ->getQuery()
            ->getResult()
        ;
    }
    */

    /*
    public function findOneBySomeField($value): ?IdriveCarRentalTransmissionTypes
    {
        return $this->createQueryBuilder('i')
            ->andWhere('i.exampleField = :val')
            ->setParameter('val', $value)
            ->getQuery()
            ->getOneOrNullResult()
        ;
    }
    */
}
