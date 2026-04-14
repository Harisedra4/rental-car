<?php

namespace App\Repository\Template\Notification;

use App\Entity\Template\Notification\Whatsapp;
use App\Model\Pagination\PaginatableInterface;
use App\Repository\PaginationTrait;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\OptimisticLockException;
use Doctrine\ORM\ORMException;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Whatsapp>
 *
 * @method Whatsapp|null find($id, $lockMode = null, $lockVersion = null)
 * @method Whatsapp|null findOneBy(array $criteria, array $orderBy = null)
 * @method Whatsapp[]    findAll()
 * @method Whatsapp[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class WhatsappRepository extends ServiceEntityRepository implements PaginatableInterface
{
    use PaginationTrait;

    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Whatsapp::class);
    }

    /**
     * @throws ORMException
     * @throws OptimisticLockException
     */
    public function add(Whatsapp $entity, bool $flush = true): void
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
    public function remove(Whatsapp $entity, bool $flush = true): void
    {
        $this->_em->remove($entity);
        if ($flush) {
            $this->_em->flush();
        }
    }

    // /**
    //  * @return Whatsapp[] Returns an array of Whatsapp objects
    //  */
    /*
    public function findByExampleField($value)
    {
        return $this->createQueryBuilder('w')
            ->andWhere('w.exampleField = :val')
            ->setParameter('val', $value)
            ->orderBy('w.id', 'ASC')
            ->setMaxResults(10)
            ->getQuery()
            ->getResult()
        ;
    }
    */

    /*
    public function findOneBySomeField($value): ?Whatsapp
    {
        return $this->createQueryBuilder('w')
            ->andWhere('w.exampleField = :val')
            ->setParameter('val', $value)
            ->getQuery()
            ->getOneOrNullResult()
        ;
    }
    */
}
