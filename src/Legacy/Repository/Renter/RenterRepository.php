<?php

namespace App\Legacy\Repository\Renter;


use App\Legacy\Entity\Renter\Renter;
use App\Legacy\Repository\AbstractRepository;
use App\Legacy\Service\Database\Connector;
use App\Legacy\Transformer\Renter\RenterTransformer;

class RenterRepository extends AbstractRepository
{
    /**
     * @var RenterTransformer $renterTransformer
     */
    protected $renterTransformer;

    public function __construct(
        Connector $databaseConnector,
        RenterTransformer $renterTransformer
    ) {
        parent::__construct($databaseConnector);
        $this->renterTransformer = $renterTransformer;
    }

    public function findRenterByBookingReference(string $bookingReference): ?Renter
    {
        $sql =  'SELECT c.* '.
                'FROM idrive_car_rental_bookings b '.
                'INNER JOIN idrive_car_rental_customers c ON c.customer_id = b.customer_id '.
                'WHERE b.booking_code = :booking_code'
        ;

        $result = $this->findOne($sql, [
            'booking_code' => $bookingReference
        ]);

        if (!$result) {
            return null;
        }

        return $this->renterTransformer->fromDb($result);
    }

    public function findRenter(int $id): ?Renter
    {
        $sql =  'SELECT c.* '.
            'FROM idrive_car_rental_customers c '.
            'WHERE c.customer_id = :id'
        ;

        $result = $this->findOne($sql, [
            'id' => $id
        ]);

        if (!$result) {
            return null;
        }

        return $this->renterTransformer->fromDb($result);
    }

    public function findAllRenters(): array
    {
        $sql =  'SELECT c.* '.
                'FROM idrive_car_rental_customers c '.
                'ORDER BY c.last_name ASC'
        ;

        $customers = $this->findAll($sql);

        if (!is_array($customers)) {
            return [];
        }

        return array_map(function($customer) {
            return $this->renterTransformer->fromDb($customer);
        }, $customers);
    }

}
