<?php

namespace App\Repository;

use App\DTO\Pagination\Pagination;
use App\Entity\ExpensesIncurred;
use App\Model\Pagination\Criteria;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\OptimisticLockException;
use Doctrine\ORM\ORMException;
use Doctrine\ORM\QueryBuilder;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<ExpensesIncurred>
 *
 * @method ExpensesIncurred|null find($id, $lockMode = null, $lockVersion = null)
 * @method ExpensesIncurred|null findOneBy(array $criteria, array $orderBy = null)
 * @method ExpensesIncurred[]    findAll()
 * @method ExpensesIncurred[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class ExpensesIncurredRepository extends ServiceEntityRepository
{
    use PaginationTrait;
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, ExpensesIncurred::class);
    }

    /**
     * @throws ORMException
     * @throws OptimisticLockException
     */
    public function add(ExpensesIncurred $entity, bool $flush = true): void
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
    public function remove(ExpensesIncurred $entity, bool $flush = true): void
    {
        $this->_em->remove($entity);
        if ($flush) {
            $this->_em->flush();
        }
    }
  protected function prepareSearchFilterQuery(Criteria $criteria): QueryBuilder
{
    $qb = $this->createQueryBuilder($this->alias);

    $data = $criteria->criteria ?? [];

    if (!empty($data['assignedRep'])) {
        $qb->andWhere($this->alias . '.assignedRep = :assignedRep')
           ->setParameter('assignedRep', $data['assignedRep']);
    }
    if (!empty($data['bookingRef'])) {
    $qb->andWhere($this->alias.'.bookingRef LIKE :bookingRef')
       ->setParameter('bookingRef', '%'.$data['bookingRef'].'%');
    }
    $qb->orderBy($this->alias . '.transactionDate', 'DESC');

    return $qb;
}

    // /**
    //  * @return ExpensesIncurred[] Returns an array of ExpensesIncurred objects
    //  */
    /*
    public function findByExampleField($value)
    {
        return $this->createQueryBuilder('e')
            ->andWhere('e.exampleField = :val')
            ->setParameter('val', $value)
            ->orderBy('e.id', 'ASC')
            ->setMaxResults(10)
            ->getQuery()
            ->getResult()
        ;
    }
    */

    /*
    public function findOneBySomeField($value): ?ExpensesIncurred
    {
        return $this->createQueryBuilder('e')
            ->andWhere('e.exampleField = :val')
            ->setParameter('val', $value)
            ->getQuery()
            ->getOneOrNullResult()
        ;
    }
    */
}
