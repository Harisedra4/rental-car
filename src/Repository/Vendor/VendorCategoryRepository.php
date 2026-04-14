<?php

namespace App\Repository\Vendor;

use App\DTO\Criteria\VendorCategoryCriteria;
use App\DTO\Criteria\VendorCriteria;
use App\DTO\Pagination\Pagination;
use App\Entity\Vendor\VendorCategory;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\QueryBuilder;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @method VendorCategory|null find($id, $lockMode = null, $lockVersion = null)
 * @method VendorCategory|null findOneBy(array $criteria, array $orderBy = null)
 * @method VendorCategory[]    findAll()
 * @method VendorCategory[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class VendorCategoryRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, VendorCategory::class);
    }

    public function getAllCategories(): array
    {
        $categories = $this->createQueryBuilder('v')
            ->select('v.name')
            ->orderBy('v.name', 'ASC')
            ->getQuery()
            ->getResult()
        ;

        $results = [];
        foreach ($categories as $category) {
            $results[$category['name']] = $category['name'];
        }

        return $results;
    }


    /*
    public function findOneBySomeField($value): ?VendorCategory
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
     * @param VendorCategoryCriteria $criteria
     * @param int $page
     * @param int $itemPerPage
     * @return Pagination
     * @throws \Doctrine\ORM\NoResultException
     * @throws \Doctrine\ORM\NonUniqueResultException
     */
    public function paginateVendorCategories(VendorCategoryCriteria $criteria, int $page, int $itemPerPage): Pagination
    {
        /**
         * Get total number of items
         */
        $totalItems = $this->getPaginatedVendorCategoriesCount($criteria);

        /**
         * Fetch vendors for current page
         */
        $orders = $this->getPaginatedVendorCategories($page, $criteria, $itemPerPage);

        return new Pagination(
            $orders,
            $page,
            $totalItems
        );
    }

    /**
     * @param VendorCategoryCriteria $criteria
     * @return int
     * @throws \Doctrine\ORM\NoResultException
     * @throws \Doctrine\ORM\NonUniqueResultException
     */
    private function getPaginatedVendorCategoriesCount(VendorCategoryCriteria $criteria): int
    {
        $qb = $this->prepareSearchFilterQuery($criteria);

        return $qb
            ->select('count(category.id) AS COUNT')
            ->getQuery()
            ->getSingleScalarResult()
            ;
    }

    /**
     * @param VendorCategoryCriteria $criteria
     * @return QueryBuilder
     */
    private function prepareSearchFilterQuery(VendorCategoryCriteria $criteria): QueryBuilder
    {
        $qb = $this->createQueryBuilder('category');

        return $qb;
    }

    /**
     * @param int $currentPage
     * @param VendorCategoryCriteria $criteria
     * @param int $itemPerPage
     * @return mixed
     */
    private function getPaginatedVendorCategories(int $currentPage, VendorCategoryCriteria $criteria, int $itemPerPage)
    {
        $qb = $this->prepareSearchFilterQuery($criteria);

        return $qb
            ->orderBy('category.updatedAt', 'DESC')
            ->setFirstResult($itemPerPage * ($currentPage - 1))
            ->setMaxResults($itemPerPage)
            ->getQuery()
            ->getResult()
            ;
    }


}
