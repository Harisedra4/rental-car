<?php

namespace App\Repository\Vendor;

use App\DTO\Criteria\VendorCriteria;
use App\DTO\Pagination\Pagination;
use App\Entity\Vendor\Vendor;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use Doctrine\ORM\QueryBuilder;

/**
 * @method Vendor|null find($id, $lockMode = null, $lockVersion = null)
 * @method Vendor|null findOneBy(array $criteria, array $orderBy = null)
 * @method Vendor[]    findAll()
 * @method Vendor[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class VendorRepository extends ServiceEntityRepository
{
    const ALLOWED_CHARACTERS = '0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ';

    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Vendor::class);
    }

    public function generateVendorCode(): string
    {
        do {
            $vendorCode = $this->generateRandomString(self::ALLOWED_CHARACTERS, 8);

            $existingVendorCode = $this->findBy(['code' => $vendorCode]);
            $hasVendorCode = ($existingVendorCode) ? true : false;

        } while($hasVendorCode === true);

        return $vendorCode;
    }

    /**
     * @param VendorCriteria $criteria
     * @param int $page
     * @param int $itemPerPage
     * @return Pagination
     * @throws \Doctrine\ORM\NoResultException
     * @throws \Doctrine\ORM\NonUniqueResultException
     */
    public function paginateVendors(VendorCriteria $criteria, int $page, int $itemPerPage): Pagination
    {
        /**
         * Get total number of items
         */
        $totalItems = $this->getPaginatedVendorsCount($criteria);

        /**
         * Fetch vendors for current page
         */
        $orders = $this->getPaginatedVendors($page, $criteria, $itemPerPage);

        return new Pagination(
            $orders,
            $page,
            $totalItems
        );
    }

    /**
     * @param VendorCriteria $criteria
     * @return int
     * @throws \Doctrine\ORM\NoResultException
     * @throws \Doctrine\ORM\NonUniqueResultException
     */
    private function getPaginatedVendorsCount(VendorCriteria $criteria): int
    {
        $qb = $this->prepareSearchFilterQuery($criteria);

        return $qb
            ->select('count(vendor.id) AS COUNT')
            ->getQuery()
            ->getSingleScalarResult()
        ;
    }

    /**
     * @param VendorCriteria $criteria
     * @return QueryBuilder
     */
    private function prepareSearchFilterQuery(VendorCriteria $criteria): QueryBuilder
    {
        $qb = $this->createQueryBuilder('vendor');

        return $qb;
    }

    /**
     * @param int $currentPage
     * @param VendorCriteria $criteria
     * @param int $itemPerPage
     * @return mixed
     */
    private function getPaginatedVendors(int $currentPage, VendorCriteria $criteria, int $itemPerPage)
    {
        $qb = $this->prepareSearchFilterQuery($criteria);

        return $qb
            ->orderBy('vendor.updatedAt', 'DESC')
            ->setFirstResult($itemPerPage * ($currentPage - 1))
            ->setMaxResults($itemPerPage)
            ->getQuery()
            ->getResult()
        ;
    }

    private function generateRandomString($input, $strength = 16)
    {
        $input_length = strlen($input);
        $random_string = '';
        for ($i = 0; $i < $strength; $i++) {
            $random_character = $input[mt_rand(0, $input_length - 1)];
            $random_string .= $random_character;
        }

        return $random_string;
    }
}
