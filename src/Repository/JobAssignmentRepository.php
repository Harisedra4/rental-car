<?php

namespace App\Repository;

use App\Entity\JobAssignment;
use App\Model\Pagination\Criteria;
use App\DTO\Pagination\Pagination;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\OptimisticLockException;
use Doctrine\ORM\ORMException;
use Doctrine\Persistence\ManagerRegistry;
use Doctrine\ORM\QueryBuilder;

/**
 * @extends ServiceEntityRepository<JobAssignment>
 *
 * @method JobAssignment|null find($id, $lockMode = null, $lockVersion = null)
 * @method JobAssignment|null findOneBy(array $criteria, array $orderBy = null)
 * @method JobAssignment[]    findAll()
 * @method JobAssignment[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class JobAssignmentRepository extends ServiceEntityRepository
{
    use PaginationTrait;

    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, JobAssignment::class);
        $this->alias = 'jab';
        $this->identifierColumn = 'id';
    }

    /**
     * @throws ORMException
     * @throws OptimisticLockException
     */
    public function add(JobAssignment $entity, bool $flush = true): void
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
    public function remove(JobAssignment $entity, bool $flush = true): void
    {
        $this->_em->remove($entity);
        if ($flush) {
            $this->_em->flush();
        }
    }

    /**
     * Prepare query with filters for pagination
     * Note: We override the trait method because we need to:
     * - Join with User table for representativeId filter
     * - Handle custom filters that don't map directly to entity columns
     */
    protected function prepareSearchFilterQuery(Criteria $criteria): QueryBuilder
    {
        $qb = $this->createQueryBuilder($this->alias)
            ->leftJoin($this->alias.'.assignedRep', 'u')
            ->addSelect('u');

        $data = $criteria->criteria ?? [];

        if (!empty($data['representativeId'])) {
            $qb->andWhere('u.id = :repId')->setParameter('repId', (int)$data['representativeId']);
        }

        if (!empty($data['reference'])) {
            $qb->andWhere($qb->expr()->like($this->alias.'.bookingRef', ':ref'))
               ->setParameter('ref', '%'.$data['reference'].'%');
        }

        if (!empty($data['references'])) {
            $qb->andWhere($this->alias.'.bookingRef IN (:refs)')->setParameter('refs', (array)$data['references']);
        }

        if (!empty($data['schedule'])) {
            $qb->andWhere($this->alias.'.taskType = :schedule')->setParameter('schedule', $data['schedule']);
        }

        if (!empty($data['assignmentDateFrom'])) {
            $qb->andWhere($this->alias.'.assignmentDate >= :dateFrom')->setParameter('dateFrom', $data['assignmentDateFrom']);
        }

        if (!empty($data['assignmentDateTo'])) {
            $qb->andWhere($this->alias.'.assignmentDate <= :dateTo')->setParameter('dateTo', $data['assignmentDateTo']);
        }

        // Order by assignment date descending (most recent first)
        $qb->orderBy($this->alias.'.assignmentDate', 'DESC');

        return $qb;
    }

    /**
     * Helper for paginated list
     */
    public function paginateBookings(Criteria $criteria, int $page, int $itemPerPage, string $listPath): Pagination
    {
        return $this->paginateCollection($criteria, $page, $itemPerPage, $listPath);
    }

    /**
     * Find the last assignment for a given date to generate incremental action IDs
     */
    public function findLastActionIdByDate(string $date): ?JobAssignment
    {
        return $this->createQueryBuilder('jab')
            ->andWhere('jab.actionId LIKE :datePattern')
            ->setParameter('datePattern', 'job_' . $date . '_%')
            ->orderBy('jab.actionId', 'DESC')
            ->setMaxResults(1)
            ->getQuery()
            ->getOneOrNullResult();
    }

    // /**
    //  * @return JobAssignmentBooking[] Returns an array of JobAssignmentBooking objects
    //  */
    /*
    public function findByExampleField($value)
    {
        return $this->createQueryBuilder('j')
            ->andWhere('j.exampleField = :val')
            ->setParameter('val', $value)
            ->orderBy('j.id', 'ASC')
            ->setMaxResults(10)
            ->getQuery()
            ->getResult()
        ;
    }
    */

    /*
    public function findOneBySomeField($value): ?JobAssignmentBooking
    {
        return $this->createQueryBuilder('j')
            ->andWhere('j.exampleField = :val')
            ->setParameter('val', $value)
            ->getQuery()
            ->getOneOrNullResult()
        ;
    }
    */
}
