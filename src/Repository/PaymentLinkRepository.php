<?php

namespace App\Repository;

use App\Entity\PaymentLink;
use App\Repository\PaginationTrait;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @method PaymentLink|null find($id, $lockMode = null, $lockVersion = null)
 * @method PaymentLink|null findOneBy(array $criteria, array $orderBy = null)
 * @method PaymentLink[]    findAll()
 * @method PaymentLink[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class PaymentLinkRepository extends ServiceEntityRepository
{
    use PaginationTrait;

    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, PaymentLink::class);
    }

    /**
     * Find payment link by UUID
     */
    public function findByUuid(string $uuid): ?PaymentLink
    {
        return $this->findOneBy(['uuid' => $uuid]);
    }

    /**
     * Find active payment links
     */
    public function findActive(): array
    {
        return $this->findBy(['isActive' => true], ['createdAt' => 'DESC']);
    }

    /**
     * Find payment links by booking reference
     */
    public function findByBookingRef(string $bookingRef): array
    {
        return $this->findBy(['bookingRef' => $bookingRef], ['createdAt' => 'DESC']);
    }

    public function findByBookingReferences(array $bookingReferences)
    {
        return $this->createQueryBuilder('pl')
            ->where('pl.bookingRef IN (:bookingReferences)')
            ->setParameter('bookingReferences', $bookingReferences)
            ->getQuery()
            ->getResult();
    }
}