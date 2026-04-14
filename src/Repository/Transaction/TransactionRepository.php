<?php

namespace App\Repository\Transaction;

use App\DTO\Criteria\TransactionCriteria;
use App\DTO\Pagination\Pagination;
use App\Entity\Transaction\Transaction;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use Doctrine\ORM\QueryBuilder;

/**
 * @method Transaction|null find($id, $lockMode = null, $lockVersion = null)
 * @method Transaction|null findOneBy(array $criteria, array $orderBy = null)
 * @method Transaction[]    findAll()
 * @method Transaction[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class TransactionRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Transaction::class);
    }

    /**
     * @param TransactionCriteria $criteria
     * @param int $page
     * @param int $itemPerPage
     * @return Pagination
     * @throws \Doctrine\ORM\NoResultException
     * @throws \Doctrine\ORM\NonUniqueResultException
     */
    public function paginateTransactions(TransactionCriteria $criteria, int $page, int $itemPerPage): Pagination
    {
        /**
         * Get total number of items
         */
        $totalItems = $this->getPaginatedTransactionsCount($criteria);

        /**
         * Fetch transactions for current page
         */
        $orders = $this->getPaginatedTransactions($page, $criteria, $itemPerPage);

        return new Pagination(
            $orders,
            $page,
            $totalItems
        );
    }

    /**
     * @param TransactionCriteria $criteria
     * @return int
     * @throws \Doctrine\ORM\NoResultException
     * @throws \Doctrine\ORM\NonUniqueResultException
     */
    private function getPaginatedTransactionsCount(TransactionCriteria $criteria): int
    {
        $qb = $this->prepareSearchFilterQuery($criteria);

        return $qb
            ->select('count(transaction.id) AS COUNT')
            ->getQuery()
            ->getSingleScalarResult()
            ;
    }

    /**
     * @param TransactionCriteria $criteria
     * @return QueryBuilder
     */
    private function prepareSearchFilterQuery(TransactionCriteria $criteria): QueryBuilder
    {
        $qb = $this->createQueryBuilder('transaction');

        if ($criteria->hasVendor()) {
            $qb
                ->innerJoin('transaction.vendor', 'v')
                ->andWhere('v.id = :vendorId')
                ->setParameter('vendorId', $criteria->getVendor())
            ;
        }

        if ($criteria->hasDateFrom()) {
            $qb
                ->andWhere('DATE(transaction.createdAt) >= DATE(:date_from)')
                ->setParameter('date_from', $criteria->getDateFrom())
            ;
        }

        if ($criteria->hasDateTo()) {
            $qb
                ->andWhere('DATE(transaction.createdAt) <= DATE(:date_to)')
                ->setParameter('date_to', $criteria->getDateTo())
            ;
        }

        return $qb;
    }

    /**
     * @param int $currentPage
     * @param TransactionCriteria $criteria
     * @param int $itemPerPage
     * @return mixed
     */
    private function getPaginatedTransactions(int $currentPage, TransactionCriteria $criteria, int $itemPerPage)
    {
        $qb = $this->prepareSearchFilterQuery($criteria);

        return $qb
            ->orderBy('transaction.updatedAt', 'DESC')
            ->setFirstResult($itemPerPage * ($currentPage - 1))
            ->setMaxResults($itemPerPage)
            ->getQuery()
            ->getResult()
            ;
    }
}
