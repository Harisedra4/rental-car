<?php

namespace App\Repository;

use App\Entity\User\User;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use Doctrine\ORM\Query;

/**
 * @method User|null find($id, $lockMode = null, $lockVersion = null)
 * @method User|null findOneBy(array $criteria, array $orderBy = null)
 * @method User[]    findAll()
 * @method User[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class UserRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, User::class);
    }

    /**
     * Find active user by username or email
     *
     * @param string $username
     * @return User|null
     * @throws \Doctrine\ORM\NonUniqueResultException
     */
    public function findOneActiveByUsernameOrEmail(string $username): ?User
    {
        return $this
            ->createQueryBuilder('u')
            ->where('u.username = :username')
            ->orWhere('u.email = :username')
            ->andWhere('u.isActive = true')
            ->setParameter('username', $username)
            ->getQuery()
            ->getOneOrNullResult(Query::HYDRATE_SIMPLEOBJECT);
    }

    public function findOneActiveByUuid(string $uuid): ?User
    {
        return $this
            ->createQueryBuilder('u')
            ->where('u.uuid = :uuid')
            ->andWhere('u.isActive = true')
            ->setParameter('uuid', $uuid)
            ->getQuery()
            ->getOneOrNullResult(Query::HYDRATE_SIMPLEOBJECT);
    }

    public function findOneActiveByUsername(string $username): ?User
    {
        return $this
            ->createQueryBuilder('u')
            ->where('u.username = :username')
            ->andWhere('u.isActive = true')
            ->setParameter('username', $username)
            ->getQuery()
            ->getOneOrNullResult(Query::HYDRATE_SIMPLEOBJECT);
    }

    public function findByRoles(array $roles)
    {
        $qb = $this->createQueryBuilder('u')
            ->leftJoin('u.userCategory', 'uc');
        $expr = $qb->expr();

        foreach ($roles as $key => $role) {
            $qb
                ->andWhere(
                    $qb->expr()->orX(
                        "JSON_CONTAINS(u.roles, :role{$key}) = 1",
                        "JSON_CONTAINS(uc.roles, :role{$key}) = 1"
                    )
                )
                ->setParameter("role{$key}", json_encode($role));
        }


        $qb->andWhere('u.isActive = :active')
            ->setParameter('active', true)
            ->orderBy('u.name', 'ASC');


        return $qb->getQuery()->getResult();
    }

    /**
     * Find all users with their business leads loaded
     *
     * @return User[]
     */
    public function findAllWithBusinessLeads(): array
    {
        return $this
            ->createQueryBuilder('u')
            ->leftJoin('u.businessLeads', 'bl')
            ->addSelect('bl')
            ->orderBy('u.name', 'ASC')
            ->getQuery()
            ->getResult();
    }
}
