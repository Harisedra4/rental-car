<?php

namespace App\Repository\Booking;

use App\Entity\Booking\Booking;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @method Booking|null find($id, $lockMode = null, $lockVersion = null)
 * @method Booking|null findOneBy(array $criteria, array $orderBy = null)
 * @method Booking[]    findAll()
 * @method Booking[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class BookingRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Booking::class);
    }

    // /**
    //  * @return Booking[] Returns an array of Booking objects
    //  */
    /*
    public function findByExampleField($value)
    {
        return $this->createQueryBuilder('b')
            ->andWhere('b.exampleField = :val')
            ->setParameter('val', $value)
            ->orderBy('b.id', 'ASC')
            ->setMaxResults(10)
            ->getQuery()
            ->getResult()
        ;
    }
    */

    /*
    public function findOneBySomeField($value): ?Booking
    {
        return $this->createQueryBuilder('b')
            ->andWhere('b.exampleField = :val')
            ->setParameter('val', $value)
            ->getQuery()
            ->getOneOrNullResult()
        ;
    }
    */
    public function findOrCreateByReference(string $reference): Booking
    {
        $booking = $this->findOneBy(['reference' => $reference]);

        if (!$booking) {
            $booking = new Booking();
            $booking->setReference($reference);
            $this->_em->persist($booking);
        }

        return $booking;
    }

    /**
     * Return bookings that have at least one captured signature on pickup or return.
     *
     * Optionally filters by reference, checked out date range (pickup) and checked in date range (return).
     * Default order: pickup date (or return date if no pickup) most recent first.
     *
     * @param string|null $reference
     * @param \DateTimeInterface|null $checkedOutDateFrom
     * @param \DateTimeInterface|null $checkedOutDateTo
     * @param \DateTimeInterface|null $checkedInDateFrom
     * @param \DateTimeInterface|null $checkedInDateTo
     * @return Booking[]
     */
    public function findSignedAgreements(
        ?string $reference = null,
        ?\DateTimeInterface $checkedOutDateFrom = null,
        ?\DateTimeInterface $checkedOutDateTo = null,
        ?\DateTimeInterface $checkedInDateFrom = null,
        ?\DateTimeInterface $checkedInDateTo = null
    ): array {
        $qb = $this->createQueryBuilder('b')
            ->leftJoin('b.pickup', 'p')
            ->leftJoin('b.returns', 'r')
            ->andWhere('p.signature IS NOT NULL OR r.signature IS NOT NULL');

        if ($reference) {
            $qb->andWhere('b.reference LIKE :reference')
               ->setParameter('reference', '%' . $reference . '%');
        }

        if ($checkedOutDateFrom !== null) {
            $qb->andWhere('p.createdAt >= :checkedOutFrom')
               ->setParameter('checkedOutFrom', $checkedOutDateFrom);
        }
        if ($checkedOutDateTo !== null) {
            $qb->andWhere('p.createdAt <= :checkedOutTo')
               ->setParameter('checkedOutTo', $checkedOutDateTo);
        }
        if ($checkedInDateFrom !== null) {
            $qb->andWhere('r.createdAt >= :checkedInFrom')
               ->setParameter('checkedInFrom', $checkedInDateFrom);
        }
        if ($checkedInDateTo !== null) {
            $qb->andWhere('r.createdAt <= :checkedInTo')
               ->setParameter('checkedInTo', $checkedInDateTo);
        }

        return $qb
            ->addOrderBy('p.createdAt', 'DESC')
            ->addOrderBy('r.createdAt', 'DESC')
            ->getQuery()
            ->getResult();
    }
}
