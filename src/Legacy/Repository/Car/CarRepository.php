<?php

namespace App\Legacy\Repository\Car;


use App\Legacy\Entity\Booking\BookingReference;
use App\Legacy\Repository\AbstractRepository;
use App\Legacy\Service\Database\Connector;
use App\Legacy\Transformer\Car\CarTransformer;
use Doctrine\DBAL\Driver\Exception;

class CarRepository extends AbstractRepository
{

    /**
     * @var CarTransformer
     */
    protected $carTransformer;

    public function __construct(
        Connector $databaseConnector,
        CarTransformer $carTransformer
    ) {
        parent::__construct($databaseConnector);
        $this->carTransformer = $carTransformer;
    }

    /**
     * Get all cars
     *
     * @return array
     * @throws \Doctrine\DBAL\DBALException
     */
    public function getCars()
    {
        $sql = 'SELECT i.item_sku, i.item_id, i.model_name, i.item_image_1, i.mileage, i.engine_capacity, '.
            'm.manufacturer_title, ft.fuel_type_title, bt.body_type_title, tt.transmission_type_title '.
            'FROM idrive_car_rental_items i '.
            'INNER JOIN idrive_car_rental_manufacturers m ON m.manufacturer_id = i.manufacturer_id '.
            'LEFT JOIN idrive_car_rental_fuel_types ft ON ft.fuel_type_id = i.fuel_type_id '.
            'LEFT JOIN idrive_car_rental_body_types bt ON bt.body_type_id = i.body_type_id '.
            'LEFT JOIN idrive_car_rental_transmission_types tt ON tt.transmission_type_id = i.transmission_type_id '
        ;

        $cars = $this->findAll($sql);

        if (!is_array($cars)) {
            return [];
        }

        return array_map(function($car) {
            return $this->carTransformer->fromDb($car);
        }, $cars);
    }

    /**
     * Update car
     *
     * @param BookingReference $booking
     * @param $previousCarReference
     * @param $newCarReference
     * @return bool
     * @throws Exception
     * @throws \Doctrine\DBAL\Exception
     */
    public function updateCar(BookingReference $booking, $previousCarReference, $newCarReference)
    {
        $param = [
            'newref'  => $newCarReference,
            'booking' => $booking->getId(),
            'oldref'  => $previousCarReference
        ];

        $sql = "UPDATE idrive_car_rental_booking_options SET item_sku = :newref where booking_id = :booking and item_sku = :oldref";

        return $this->update($sql, $param);
    }
}
