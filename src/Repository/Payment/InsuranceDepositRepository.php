<?php

namespace App\Repository\Payment;

use App\Entity\Payment\InsuranceDeposit;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\OptimisticLockException;
use Doctrine\ORM\ORMException;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<InsuranceDeposit>
 *
 * @method InsuranceDeposit|null find($id, $lockMode = null, $lockVersion = null)
 * @method InsuranceDeposit|null findOneBy(array $criteria, array $orderBy = null)
 * @method InsuranceDeposit[]    findAll()
 * @method InsuranceDeposit[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class InsuranceDepositRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, InsuranceDeposit::class);
    }

    /**
     * @throws ORMException
     * @throws OptimisticLockException
     */
    public function add(InsuranceDeposit $entity, bool $flush = true): void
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
    public function remove(InsuranceDeposit $entity, bool $flush = true): void
    {
        $this->_em->remove($entity);
        if ($flush) {
            $this->_em->flush();
        }
    }

    // /**
    //  * @return InsuranceDeposit[] Returns an array of InsuranceDeposit objects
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
    public function findOneBySomeField($value): ?InsuranceDeposit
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
