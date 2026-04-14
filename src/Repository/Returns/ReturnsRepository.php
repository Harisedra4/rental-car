<?php

namespace App\Repository\Returns;

use App\Entity\Returns\Returns;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @method Returns|null find($id, $lockMode = null, $lockVersion = null)
 * @method Returns|null findOneBy(array $criteria, array $orderBy = null)
 * @method Returns[]    findAll()
 * @method Returns[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class ReturnsRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Returns::class);
    }

    // /**
    //  * @return Returns[] Returns an array of Returns objects
    //  */
    /*
    public function findByExampleField($value)
    {
        return $this->createQueryBuilder('c')
            ->andWhere('c.exampleField = :val')
            ->setParameter('val', $value)
            ->orderBy('c.id', 'ASC')
            ->setMaxResults(10)
            ->getQuery()
            ->getResult()
        ;
    }
    */

    /*
    public function findOneBySomeField($value): ?Returns
    {
        return $this->createQueryBuilder('c')
            ->andWhere('c.exampleField = :val')
            ->setParameter('val', $value)
            ->getQuery()
            ->getOneOrNullResult()
        ;
    }
    */
}
