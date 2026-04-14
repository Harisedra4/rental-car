<?php

namespace App\Wp\Repository;

use App\Wp\Entity\IdriveCarRentalFuelTypes;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\OptimisticLockException;
use Doctrine\ORM\ORMException;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<IdriveCarRentalFuelTypes>
 *
 * @method IdriveCarRentalFuelTypes|null find($id, $lockMode = null, $lockVersion = null)
 * @method IdriveCarRentalFuelTypes|null findOneBy(array $criteria, array $orderBy = null)
 * @method IdriveCarRentalFuelTypes[]    findAll()
 * @method IdriveCarRentalFuelTypes[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class IdriveCarRentalFuelTypesRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, IdriveCarRentalFuelTypes::class);
    }

    /**
     * @throws ORMException
     * @throws OptimisticLockException
     */
    public function add(IdriveCarRentalFuelTypes $entity, bool $flush = true): void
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
    public function remove(IdriveCarRentalFuelTypes $entity, bool $flush = true): void
    {
        $this->_em->remove($entity);
        if ($flush) {
            $this->_em->flush();
        }
    }

    // /**
    //  * @return IdriveCarRentalFuelTypes[] Returns an array of IdriveCarRentalFuelTypes objects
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
    public function findOneBySomeField($value): ?IdriveCarRentalFuelTypes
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
