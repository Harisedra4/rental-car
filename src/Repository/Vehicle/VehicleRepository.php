<?php

namespace App\Repository\Vehicle;

use App\DTO\Pagination\Pagination;
use App\Entity\Booking\BookingStatus;
use App\Entity\Vehicle\Vehicle;
use App\Entity\Vehicle\VehicleBlockingPeriod;
use App\Entity\Vehicle\VehicleOccupation;
use App\Model\Pagination\Criteria;
use App\Model\Pagination\PaginatableInterface;
use App\Repository\PaginationTrait;
use App\Utils\CriteriaBuilder;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\QueryBuilder;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Vehicle>
 *
 * @method Vehicle|null find($id, $lockMode = null, $lockVersion = null)
 * @method Vehicle|null findOneBy(array $criteria, array $orderBy = null)
 * @method Vehicle[]    findAll()
 * @method Vehicle[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class VehicleRepository extends ServiceEntityRepository implements PaginatableInterface
{
    use PaginationTrait;

    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Vehicle::class);
    }

    /**
     * @param Vehicle $entity
     * @param bool $flush
     */
    public function add(Vehicle $entity, bool $flush = true): void
    {
        $this->_em->persist($entity);
        if ($flush) {
            $this->_em->flush();
        }
    }

    /**
     * @param Vehicle $entity
     * @param bool $flush
     */
    public function remove(Vehicle $entity, bool $flush = true): void
    {
        $this->_em->remove($entity);
        if ($flush) {
            $this->_em->flush();
        }
    }

    /**
     * Override to handle supplier and businessLead filters by id (join + where).
     *
     * @param Criteria $criteria
     * @return QueryBuilder
     */
    protected function prepareSearchFilterQuery(Criteria $criteria): QueryBuilder
    {
        $qb = $this->createQueryBuilder($this->alias);
        $expr = $qb->expr();

        foreach ($criteria->criteria as $key => $value) {
            if ($value === null || $value === '') {
                continue;
            }

            if ($key === 'supplier' && is_numeric($value)) {
                $qb->innerJoin($this->alias . '.supplier', 'vehicle_supplier_filter')
                    ->andWhere($expr->eq('vehicle_supplier_filter.id', ':supplierId'))
                    ->setParameter('supplierId', (int) $value);
                continue;
            }

            if ($key === 'businessLead' && is_numeric($value)) {
                $qb->innerJoin($this->alias . '.businessLead', 'vehicle_business_lead_filter')
                    ->andWhere($expr->eq('vehicle_business_lead_filter.id', ':businessLeadId'))
                    ->setParameter('businessLeadId', (int) $value);
                continue;
            }

            if ($key === 'modelItemIds' && is_array($value)) {
                if (count($value) === 0) {
                    $qb->andWhere($expr->eq('1', '0'));
                } else {
                    $qb->andWhere($expr->in($this->alias . '.model', ':modelItemIds'))
                        ->setParameter('modelItemIds', $value);
                }
                continue;
            }

            if (is_array($value) && isset($value['value'], $value['operator'])) {
                $actualValue = $value['value'];
                $operator = $value['operator'];
                $fieldName = $value['field'] ?? $key;

                switch ($operator) {
                    case CriteriaBuilder::OPERATOR_LIKE:
                        $qb->andWhere($expr->like($this->alias . '.' . $fieldName, ":$key"));
                        $qb->setParameter($key, '%' . $actualValue . '%');
                        break;
                    case CriteriaBuilder::OPERATOR_NOT_LIKE:
                        $qb->andWhere($expr->notLike($this->alias . '.' . $fieldName, ":$key"));
                        $qb->setParameter($key, '%' . $actualValue . '%');
                        break;
                    case CriteriaBuilder::OPERATOR_STARTS_WITH:
                        $qb->andWhere($expr->like($this->alias . '.' . $fieldName, ":$key"));
                        $qb->setParameter($key, $actualValue . '%');
                        break;
                    case CriteriaBuilder::OPERATOR_ENDS_WITH:
                        $qb->andWhere($expr->like($this->alias . '.' . $fieldName, ":$key"));
                        $qb->setParameter($key, '%' . $actualValue);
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
                        $qb->andWhere($expr->eq($this->alias . '.' . $fieldName, ":$key"));
                        $qb->setParameter($key, $actualValue);
                        break;
                }
            } else {
                $qb->andWhere($expr->eq($this->alias . '.' . $key, ":$key"));
                $qb->setParameter($key, $value);
            }
        }

        return $qb;
    }

    // /**
    //  * @return Vehicle[] Returns an array of Vehicle objects
    //  */
    /*
    public function findByExampleField($value)
    {
        return $this->createQueryBuilder('v')
            ->andWhere('v.exampleField = :val')
            ->setParameter('val', $value)
            ->orderBy('v.id', 'ASC')
            ->setMaxResults(10)
            ->getQuery()
            ->getResult()
        ;
    }
    */

    /*
    public function findOneBySomeField($value): ?Vehicle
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
     * @param $startDate
     * @param $endDate
     * @param Vehicle|null $currentVehicle
     * @return QueryBuilder
     */
    public function getFreeVehiclesQueryBuilder($startDate, $endDate, ?Vehicle $currentVehicle = null, ?string $vehType = null): QueryBuilder
    {
        $qb = $this->createQueryBuilder('v');
        $expr = $qb->expr();

        // Jointure avec la dernière occupation pour obtenir la date de fin de la dernière utilisation
        $qb->leftJoin(
            VehicleOccupation::class,
            'vo_last',
            'WITH',
            'vo_last.vehicle = v AND vo_last.endDate = (
                SELECT MAX(vo_inner.endDate)
                FROM ' . VehicleOccupation::class . ' vo_inner
                LEFT JOIN ' . BookingStatus::class . ' bs_inner WITH bs_inner.bookingReference = vo_inner.bookingReference
                WHERE vo_inner.vehicle = v
                AND vo_inner.endDate < :now
                AND (bs_inner.status IS NULL OR bs_inner.status NOT IN (:inactiveStatus))
            )'
        );

        $qb->setParameter('now', new \DateTime());
        $qb->setParameter('inactiveStatus', ['canceled', 'declined']);

        // Vérifier qu'il n'y a pas de période de blocage qui chevauche
        $qb->andWhere(
            $expr->not(
                $expr->exists(
                    $this->_em->createQueryBuilder()
                        ->select('1')
                        ->from(VehicleBlockingPeriod::class, 'bp_check')
                        ->where('bp_check.vehicle = v')
                        ->andWhere(
                            $expr->andX(
                                $expr->lt('bp_check.startDate', ':endDate'),
                                $expr->gt('bp_check.endDate', ':startDate')
                            )
                        )
                        ->getDQL()
                )
            )
        )
            ->setParameter('startDate', $startDate)
            ->setParameter('endDate', $endDate);

        // Si c'est le véhicule actuel, on l'inclut même s'il est complètement occupé
        if ($currentVehicle) {
            $qb->orWhere($expr->eq('v.id', ':currentVehicleId'))
                ->setParameter('currentVehicleId', $currentVehicle->getId());
        } else {
            // Vérifier qu'il n'y a pas d'occupation active qui chevauche avec la date de début
            $qb->andWhere(
                $expr->not(
                    $expr->exists(
                        $this->_em->createQueryBuilder()
                            ->select('1')
                            ->from(VehicleOccupation::class, 'vo_check')
                            ->leftJoin(BookingStatus::class, 'bs_check', 'WITH', 'bs_check.bookingReference = vo_check.bookingReference')
                            ->where('vo_check.vehicle = v')
                            ->andWhere(
                                $expr->andX(
                                    // L'occupation est active (pas annulée ou rejetée)
                                    $expr->orX(
                                        $expr->isNull('bs_check.status'),
                                        $expr->notIn('bs_check.status', ':inactiveStatus')
                                    ),
                                    // L'occupation chevauche avec la date de début uniquement
                                    $expr->andX(
                                        $expr->lte('vo_check.startDate', ':startDate'),
                                        $expr->gte('vo_check.endDate', ':startDate')
                                    )
                                )
                            )
                            ->getDQL()
                    )
                )
            );
        }

        if ($vehType) {
            $qb->andWhere('v.model = :vehType')
                ->setParameter('vehType', $vehType);
        }

        // Tri chronologique :
        // 1. Par date de fin de la dernière occupation (NULL en premier = jamais utilisés)
        // 2. Pour les véhicules jamais utilisés (NULL), trier par date de création (les plus anciens en premier)
        // 3. En dernier recours, trier par numéro de véhicule
         $qb
            ->addSelect('COALESCE(vo_last.endDate, v.createdAt) AS HIDDEN sortDate')
            ->orderBy('sortDate', 'ASC');

        return $qb;
    }

    /**
     * Récupère la date de fin de la dernière occupation terminée pour une liste de véhicules
     * @param array $vehicleIds
     * @return array
     */
    public function getLastOccupationEndDatesForVehicles(array $vehicleIds): array
    {
        if (empty($vehicleIds)) {
            return [];
        }

        $qb = $this->getEntityManager()->createQueryBuilder();
        $qb->select('IDENTITY(vo.vehicle) as vehicle_id', 'MAX(vo.endDate) as last_end_date')
            ->from(VehicleOccupation::class, 'vo')
            ->where('vo.vehicle IN (:vehicleIds)')
            ->andWhere('vo.endDate < :now')
            ->setParameter('vehicleIds', $vehicleIds)
            ->setParameter('now', new \DateTime())
            ->groupBy('vo.vehicle');

        $results = $qb->getQuery()->getResult();

        $lastEndDates = [];
        foreach ($results as $result) {
            $lastEndDates[$result['vehicle_id']] = $result['last_end_date'];
        }

        return $lastEndDates;
    }

    /**
     * Retourne une pagination de segments de disponibilité pour chaque véhicule (timeline prévisionnelle).
     * @param array $filters ['number' => ..., 'status' => ..., 'date' => ...]
     * @param int $page
     * @param int $limit
     * @return Pagination
     */
    public function findVehiclesWithAvailability(array $filters, int $page, int $limit, ?string $listPath = ''): Pagination
    {
        $qb = $this->createQueryBuilder('v')
            ->leftJoin('v.vehicleOccupations', 'vo')
            ->leftJoin('v.blockingPeriods', 'bp')
            ->addSelect('vo', 'bp');

        // Filtre numéro de véhicule
        if (!empty($filters['number'])) {
            $qb->andWhere('v.number LIKE :number')
                ->setParameter('number', '%' . $filters['number'] . '%');
        }

        $vehicles = $qb->getQuery()->getResult();
        $now = new \DateTime();
        $dateFilter = !empty($filters['date']) ? new \DateTime($filters['date']) : null;
        $statusFilter = $filters['status'] ?? null;

        $segments = [];
        $vehicleIds = [];
        /** @var Vehicle $vehicle */
        foreach ($vehicles as $vehicle) {
            $vehicleIds[] = $vehicle->getId();
            // Récupérer toutes les périodes futures (occupations et blocages)
            $periods = [];
            foreach ($vehicle->getVehicleOccupations() as $occ) {
                if ($occ->getEndDate() >= $now) {
                    $periods[] = [
                        'id' => $occ->getId(),
                        'type' => 'Assigned',
                        'start' => $occ->getStartDate(),
                        'end' => $occ->getEndDate(),
                    ];
                }
            }
            foreach ($vehicle->getBlockingPeriods() as $bp) {
                if ($bp->getEndDate() >= $now) {
                    $periods[] = [
                        'id' => $bp->getId(),
                        'type' => 'Blocked',
                        'start' => $bp->getStartDate(),
                        'end' => $bp->getEndDate(),
                    ];
                }
            }
            // Trier toutes les périodes par date de début
            usort($periods, function ($a, $b) {
                return $a['start'] <=> $b['start'];
            });

            $timeline = [];
            $cursor = clone $now;
            for ($i = 0; $i < count($periods); $i++) {
                $period = $periods[$i];
                // Si le curseur est avant la période, il y a un intervalle libre
                if ($cursor < $period['start']) {
                    $nextType = $period['type'] === 'Assigned' || $period['type'] === 'Blocked' ? 'Partly Free' : 'Free';
                    $timeline[] = [
                        'id' => null,
                        'vehicle' => $vehicle,
                        'status' => $nextType,
                        'date_from' => clone $cursor,
                        'date_to' => clone $period['start'],
                    ];
                }
                // Ajouter la période elle-même
                $timeline[] = [
                    'id' => $period['id'],
                    'vehicle' => $vehicle,
                    'status' => $period['type'],
                    'date_from' => clone $period['start'],
                    'date_to' => clone $period['end'],
                ];
                $cursor = $period['end'] > $cursor ? clone $period['end'] : $cursor;
            }
            // Après la dernière période, intervalle libre jusqu'à ... (aucune fin)
            if (empty($periods) || $cursor > $now) {
                $timeline[] = [
                    'id' => null,
                    'vehicle' => $vehicle,
                    'status' => 'Free',
                    'date_from' => clone $cursor,
                    'date_to' => null,
                ];
            }

            // Ajouter tous les segments à la liste globale
            foreach ($timeline as $segment) {
                // Filtrage par statut
                if ($statusFilter && strtolower($segment['status']) !== strtolower($statusFilter)) {
                    continue;
                }
                // Filtrage par date (intersection)
                if ($dateFilter) {
                    $from = $segment['date_from'];
                    $to = $segment['date_to'];
                    if ($to && ($dateFilter < $from || $dateFilter > $to)) {
                        continue;
                    } elseif (!$to && $dateFilter < $from) {
                        continue;
                    }
                }
                $segments[] = $segment;
            }
        }

        $lastEndDates = $this->getLastOccupationEndDatesForVehicles($vehicleIds);
        // Ajouter les dates de dernier retour aux segments
        foreach ($segments as &$segment) {
            $vehicleId = $segment['vehicle']->getId();
            $segment['last_return_date'] = $lastEndDates[$vehicleId] ?? null;
        }

        // Tri par date de début (date_from)
        usort($segments, function ($a, $b) {
            $aDate = $a['date_from'] ?? new \DateTime('1970-01-01');
            $bDate = $b['date_from'] ?? new \DateTime('1970-01-01');
            return $aDate <=> $bDate;
        });

        // Pagination
        $total = count($segments);
        $offset = ($page - 1) * $limit;
        $items = array_slice($segments, $offset, $limit);

        return new Pagination($items, $page, $total, $limit, $listPath);
    }
}
