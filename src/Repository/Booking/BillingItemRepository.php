<?php

namespace App\Repository\Booking;

use App\Entity\Booking\BillingItem;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<BillingItem>
 *
 * @method BillingItem|null find($id, $lockMode = null, $lockVersion = null)
 * @method BillingItem|null findOneBy(array $criteria, array $orderBy = null)
 * @method BillingItem[]    findAll()
 * @method BillingItem[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class BillingItemRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, BillingItem::class);
    }
}
