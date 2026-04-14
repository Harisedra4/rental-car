<?php

namespace App\Repository;

use App\DTO\Pagination\Pagination;
use App\Model\Pagination\Criteria;
use App\Utils\CriteriaBuilder;
use Doctrine\ORM\NonUniqueResultException;
use Doctrine\ORM\NoResultException;
use Doctrine\ORM\QueryBuilder;

trait PaginationTrait
{
    public $alias = 'paginated';
    public $identifierColumn = 'id';

    /**
     * @param Criteria $criteria
     * @return int
     * @throws NoResultException
     * @throws NonUniqueResultException
     */
    public function getTotalItems(Criteria $criteria): int
    {
        $qb = $this->prepareSearchFilterQuery($criteria);

        return $qb
            ->select("count($this->alias.$this->identifierColumn) AS COUNT")
            ->getQuery()
            ->getSingleScalarResult()
            ;
    }

    /**
     * @param Criteria $criteria
     * @return QueryBuilder
     */
    protected function prepareSearchFilterQuery(Criteria $criteria): QueryBuilder
    {
        $qb = $this->createQueryBuilder($this->alias);
        $expr = $qb->expr();

        foreach ($criteria->criteria as $key => $value) {
            if (!$value) continue;

            // Vérifier si la valeur est un tableau avec des métadonnées de comparaison
            if (is_array($value) && isset($value['value']) && isset($value['operator'])) {
                $actualValue = $value['value'];
                $operator = $value['operator'];
                // Support pour un nom de champ personnalisé
                $fieldName = isset($value['field']) ? $value['field'] : $key;

                switch ($operator) {
                    case CriteriaBuilder::OPERATOR_LIKE:
                        $qb->andWhere($expr->like($this->alias . '.' . $fieldName, ":$key"));
                        $qb->setParameter($key, "%{$actualValue}%");
                        break;
                    case CriteriaBuilder::OPERATOR_NOT_LIKE:
                        $qb->andWhere($expr->notLike($this->alias . '.' . $fieldName, ":$key"));
                        $qb->setParameter($key, "%{$actualValue}%");
                        break;
                    case CriteriaBuilder::OPERATOR_STARTS_WITH:
                        $qb->andWhere($expr->like($this->alias . '.' . $fieldName, ":$key"));
                        $qb->setParameter($key, "{$actualValue}%");
                        break;
                    case CriteriaBuilder::OPERATOR_ENDS_WITH:
                        $qb->andWhere($expr->like($this->alias . '.' . $fieldName, ":$key"));
                        $qb->setParameter($key, "%{$actualValue}");
                        break;
                    case CriteriaBuilder::OPERATOR_GT:
                        $qb->andWhere($expr->gt($this->alias . '.' . $fieldName, ":$key"));
                        $qb->setParameter($key, $actualValue);
                        break;
                    case CriteriaBuilder::OPERATOR_GTE:
                        $qb->andWhere($expr->gte($this->alias . '.' . $fieldName, ":$key"));
                        $qb->setParameter($key, $actualValue);
                        break;
                    case CriteriaBuilder::OPERATOR_LT:
                        $qb->andWhere($expr->lt($this->alias . '.' . $fieldName, ":$key"));
                        $qb->setParameter($key, $actualValue);
                        break;
                    case CriteriaBuilder::OPERATOR_LTE:
                        $qb->andWhere($expr->lte($this->alias . '.' . $fieldName, ":$key"));
                        $qb->setParameter($key, $actualValue);
                        break;
                    case CriteriaBuilder::OPERATOR_NEQ:
                        $qb->andWhere($expr->neq($this->alias . '.' . $fieldName, ":$key"));
                        $qb->setParameter($key, $actualValue);
                        break;
                    default:
                        // Par défaut, utiliser l'égalité
                        $qb->andWhere($expr->eq($this->alias . '.' . $fieldName, ":$key"));
                        $qb->setParameter($key, $actualValue);
                        break;
                }
            } else {
                // Comportement par défaut : égalité stricte
                $qb->andWhere($expr->eq($this->alias . '.' . $key, ":$key"));
                $qb->setParameter($key, $value);
            }
        }

        return $qb;
    }

    /**
     * @param int $currentPage
     * @param Criteria $criteria
     * @param int $itemPerPage
     * @return mixed
     */
    protected function getCurrentPageData(int $currentPage, Criteria $criteria, int $itemPerPage)
    {
        $qb = $this->prepareSearchFilterQuery($criteria);

        return $qb
            ->orderBy($this->alias . '.' . $this->identifierColumn, 'DESC')
            ->setFirstResult($itemPerPage * ($currentPage - 1))
            ->setMaxResults($itemPerPage)
            ->getQuery()
            ->getResult()
            ;
    }


    /**
     * @param Criteria $criteria
     * @param int $page
     * @param int $itemPerPage
     * @param string $listPath
     * @return Pagination
     * @throws NoResultException
     * @throws NonUniqueResultException
     */
    public function paginateCollection(Criteria $criteria, int $page, int $itemPerPage, string $listPath): Pagination
    {
        $totalItems = $this->getTotalItems($criteria);

        $orders = $this->getCurrentPageData($page, $criteria, $itemPerPage);

        return new Pagination(
            $orders,
            $page,
            $totalItems,
            $itemPerPage,
            $listPath
        );
    }
}