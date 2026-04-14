<?php

namespace App\Legacy\Repository\Booking;


use App\Legacy\Entity\Booking\Booking;
use App\Legacy\Entity\Booking\BookingReference;
use App\Legacy\Repository\AbstractRepository;
use App\Legacy\Service\Database\Connector;
use App\Legacy\Transformer\Booking\BookingTransformer;
use DateTime;
use Doctrine\DBAL\DBALException;

class BookingRepository extends AbstractRepository
{
    /**
     * @var BookingTransformer $bookingTransformer
     */
    protected $bookingTransformer;

    public function __construct(
        Connector $databaseConnector,
        BookingTransformer $bookingTransformer
    ) {
        parent::__construct($databaseConnector);
        $this->bookingTransformer = $bookingTransformer;
    }

    public function getBookingMonthly()
    {
        $bookings = [];
        $sql =  'SELECT  MONTH(FROM_UNIXTIME(booking_timestamp)) as month, YEAR(FROM_UNIXTIME(booking_timestamp)) as year, COUNT(*) as count '.
                'FROM idrive_car_rental_bookings '.
                'GROUP BY MONTH(FROM_UNIXTIME(booking_timestamp)), YEAR(FROM_UNIXTIME(booking_timestamp))'
        ;


        $results = $this->findAll($sql);

        foreach ($results as $result) {
            $bookings[(int) $result['year']][(int) $result['month']] = $result['count'];
        }

        return $bookings;
    }

    /**
     * Get total number of booking in legacy database
     *
     * @param null|string $pickupDate
     * @param null|string $returnDate
     * @param null|string $bookedDate
     * @param null|string $keyword
     * @param null|string $renter
     *
     * @return int
     * @throws \Doctrine\DBAL\DBALException
     */
    public function countBookings(
        ?string $pickupDate,
        ?string $returnDate,
        ?string $bookedDate,
        ?string $keyword,
        ?string $renter
    ): int
    {
        $initWhereClause = false;
        $params = [];

        $sql =  'SELECT b.booking_id '.
                'FROM idrive_car_rental_bookings b '.
                'INNER JOIN idrive_car_rental_customers c ON c.customer_id = b.customer_id '.
                'INNER JOIN idrive_car_rental_locations lp ON lp.location_code = b.pickup_location_code '.
                'INNER JOIN idrive_car_rental_locations lr ON lr.location_code = b.return_location_code '
        ;

        if (!empty($keyword)) {
            $sql .= 'WHERE b.booking_code LIKE :booking_code ';
            $params['booking_code'] = "%$keyword%";
            $initWhereClause = true;
        }

        if (!empty($pickupDate)) {
            $joinClause = ($initWhereClause === true) ? 'AND' : 'WHERE';
            $initWhereClause = true;

            $pickupDateObj = new \DateTime($pickupDate);
            $params['pickup_start_day'] = \DateTime::createFromFormat('Y-m-d H:i:s', ($pickupDateObj->format('Y-m-d 00:00:00')))->getTimestamp();
            $params['pickup_end_day'] = \DateTime::createFromFormat('Y-m-d H:i:s', ($pickupDateObj->format('Y-m-d 23:59:59')))->getTimestamp();

            $sql .= sprintf('%s pickup_timestamp >= :pickup_start_day AND pickup_timestamp <= :pickup_end_day ', $joinClause);
        }

        if (!empty($returnDate)) {
            $joinClause = ($initWhereClause === true) ? 'AND' : 'WHERE';
            $initWhereClause = true;

            $returnDateObj = new \DateTime($returnDate);
            $params['return_start_day'] = \DateTime::createFromFormat('Y-m-d H:i:s', ($returnDateObj->format('Y-m-d 00:00:00')))->getTimestamp();
            $params['return_end_day'] = \DateTime::createFromFormat('Y-m-d H:i:s', ($returnDateObj->format('Y-m-d 23:59:59')))->getTimestamp();

            $sql .= sprintf('%s return_timestamp >= :return_start_day AND return_timestamp <= :return_end_day ', $joinClause);
        }

        if (!empty($bookedDate)) {
            $joinClause = ($initWhereClause === true) ? 'AND' : 'WHERE';
            $initWhereClause = true;
            $bookedDateObj = new \DateTime($bookedDate);
            $sql .= sprintf('%s DATE(FROM_UNIXTIME(`booking_timestamp`)) = "%s" ', $joinClause, $bookedDateObj->format('Y-m-d'));
        }

        if (!empty($renter)) {
            $joinClause = ($initWhereClause === true) ? 'AND' : 'WHERE';
            $initWhereClause = true;
            $sql .= sprintf('%s c.customer_id = :customer_id ', $joinClause);
            $params['customer_id'] = $renter;
        }

        $sql .= 'ORDER BY b.booking_timestamp DESC ';

        $count = $this->count($sql, $params);

        return $count;
    }

    /**
     * Get bookings with limit from legacy database
     *
     * @param int $page
     * @param null|string $pickupDate
     * @param null|string $returnDate
     * @param null|string $bookedDate
     * @param null|string $keyword
     * @param null|string $renter
     * @param int $numElements
     *
     * @return Booking[]
     * @throws \Doctrine\DBAL\DBALException
     */
    public function getBookings(
        int $page,
        ?string $pickupDate,
        ?string $returnDate,
        ?string $bookedDate,
        ?string $keyword,
        ?string $renter,
        int $numElements = 20,
        ?bool $withCar = false,
        ?array &$bookingReferences = []
    ): array
    {
        $initWhereClause = false;
        $params = [];
        $offset = ($page - 1) * $numElements;

        $sql =  'SELECT b.booking_id, b.booking_code, b.pickup_timestamp, b.return_timestamp, b.booking_timestamp,  b.is_block, b.is_cancelled, '.
                'c.*, lp.location_name as pickup_location, lr.location_name as return_location '.
                'FROM idrive_car_rental_bookings b '.
                'INNER JOIN idrive_car_rental_customers c ON c.customer_id = b.customer_id '.
                'INNER JOIN idrive_car_rental_locations lp ON lp.location_code = b.pickup_location_code '.
                'INNER JOIN idrive_car_rental_locations lr ON lr.location_code = b.return_location_code '
        ;

        if (!empty($keyword)) {
            $sql .= 'WHERE b.booking_code LIKE :booking_code ';
            $params['booking_code'] = "%$keyword%";
            $initWhereClause = true;
        }

        if (!empty($pickupDate)) {
            $joinClause = ($initWhereClause === true) ? 'AND' : 'WHERE';
            $initWhereClause = true;

            $pickupDateObj = new \DateTime($pickupDate);
            $params['pickup_start_day'] = \DateTime::createFromFormat('Y-m-d H:i:s', ($pickupDateObj->format('Y-m-d 00:00:00')))->getTimestamp();
            $params['pickup_end_day'] = \DateTime::createFromFormat('Y-m-d H:i:s', ($pickupDateObj->format('Y-m-d 23:59:59')))->getTimestamp();

            $sql .= sprintf('%s pickup_timestamp >= :pickup_start_day AND pickup_timestamp <= :pickup_end_day ', $joinClause);
        }

        if (!empty($returnDate)) {
            $joinClause = ($initWhereClause === true) ? 'AND' : 'WHERE';
            $initWhereClause = true;

            $returnDateObj = new \DateTime($returnDate);
            $params['return_start_day'] = \DateTime::createFromFormat('Y-m-d H:i:s', ($returnDateObj->format('Y-m-d 00:00:00')))->getTimestamp();
            $params['return_end_day'] = \DateTime::createFromFormat('Y-m-d H:i:s', ($returnDateObj->format('Y-m-d 23:59:59')))->getTimestamp();

            $sql .= sprintf('%s return_timestamp >= :return_start_day AND return_timestamp <= :return_end_day ', $joinClause);
        }

        if (!empty($bookedDate)) {
            $joinClause = ($initWhereClause === true) ? 'AND' : 'WHERE';
            $initWhereClause = true;
            $bookedDateObj = new \DateTime($bookedDate);
            $sql .= sprintf('%s DATE(FROM_UNIXTIME(`booking_timestamp`)) = "%s" ', $joinClause, $bookedDateObj->format('Y-m-d'));
        }

        if (!empty($renter)) {
            $joinClause = ($initWhereClause === true) ? 'AND' : 'WHERE';
            $initWhereClause = true;
            $sql .= sprintf('%s c.customer_id = :customer_id ', $joinClause);
            $params['customer_id'] = $renter;
        }

        $sql .= 'ORDER BY b.booking_timestamp DESC '.
            'LIMIT '. $numElements. ' '.
            'OFFSET '.$offset. ' '
        ;

        $bookings = $this->findAll($sql, $params);

        if (!is_array($bookings)) {
            return [];
        }

        return array_map(function($booking) use ($withCar, &$bookingReferences) {
            if ($withCar) {
                /**
                 * Find booked car
                 */
                $sql = 'SELECT bo.units_booked, i.item_sku, i.item_id, i.model_name, i.item_image_1, i.mileage, i.engine_capacity, '.
                    'm.manufacturer_title, ft.fuel_type_title, bt.body_type_title, tt.transmission_type_title, pg.price_group_name '.
                    'FROM idrive_car_rental_booking_options bo '.
                    'INNER JOIN idrive_car_rental_items i ON i.item_sku = bo.item_sku '.
                    'INNER JOIN idrive_car_rental_manufacturers m ON m.manufacturer_id = i.manufacturer_id '.
                    'LEFT JOIN idrive_car_rental_fuel_types ft ON ft.fuel_type_id = i.fuel_type_id '.
                    'LEFT JOIN idrive_car_rental_body_types bt ON bt.body_type_id = i.body_type_id '.
                    'LEFT JOIN idrive_car_rental_transmission_types tt ON tt.transmission_type_id = i.transmission_type_id '.
                    'LEFT JOIN idrive_car_rental_price_groups pg ON pg.price_group_id = i.price_group_id '.
                    'WHERE bo.booking_id = :booking_id'
                ;

                $booking['car'] = $this->findOne($sql, [
                    'booking_id' => $booking['booking_id']
                ]);

            }
            $bookingReferences[] = $booking['booking_code'];
            return $this->bookingTransformer->fromDb($booking);
        }, $bookings);
    }

    /**
     * Find single booking
     *
     * @param string $bookingReference
     * @param string $view
     *
     * @return Booking|null
     * @throws DBALException
     */
    public function findBooking(string $bookingReference, $view = 'teaser'): ?Booking
    {
        $sql =  'SELECT b.booking_id, b.booking_code, b.pickup_timestamp, b.return_timestamp, b.booking_timestamp, b.is_block, b.is_cancelled, '.
                'c.*, lp.location_name as pickup_location, lr.location_name as return_location '.
                'FROM idrive_car_rental_bookings b '.
                'INNER JOIN idrive_car_rental_customers c ON c.customer_id = b.customer_id '.
                'INNER JOIN idrive_car_rental_locations lp ON lp.location_code = b.pickup_location_code '.
                'INNER JOIN idrive_car_rental_locations lr ON lr.location_code = b.return_location_code '.
                'WHERE b.booking_code = :booking_code'
        ;

        $booking = $this->findOne($sql, [
            'booking_code' => $bookingReference
        ]);

        if (!$booking) {
            return null;
        }

        if ($view === 'full') {
            /**
             * Find booked car
             */
            $sql = 'SELECT bo.units_booked, i.item_sku, i.item_id, i.model_name, i.item_image_1, i.mileage, i.engine_capacity, '.
                   'm.manufacturer_title, ft.fuel_type_title, bt.body_type_title, tt.transmission_type_title '.
                   'FROM idrive_car_rental_booking_options bo '.
                   'INNER JOIN idrive_car_rental_items i ON i.item_sku = bo.item_sku '.
                   'INNER JOIN idrive_car_rental_manufacturers m ON m.manufacturer_id = i.manufacturer_id '.
                   'LEFT JOIN idrive_car_rental_fuel_types ft ON ft.fuel_type_id = i.fuel_type_id '.
                   'LEFT JOIN idrive_car_rental_body_types bt ON bt.body_type_id = i.body_type_id '.
                   'LEFT JOIN idrive_car_rental_transmission_types tt ON tt.transmission_type_id = i.transmission_type_id '.
                   'WHERE bo.booking_id = :booking_id'
            ;

            $booking['car'] = $this->findOne($sql, [
              'booking_id' => $booking['booking_id']
            ]);

            /**
             * Find extra options
             */
            $sql = 'SELECT e.extra_name, e.extra_sku, e.extra_id, bo.units_booked '.
                   'FROM idrive_car_rental_booking_options bo '.
                   'INNER JOIN idrive_car_rental_extras e ON e.extra_sku = bo.extra_sku '.
                   'WHERE bo.booking_id = :booking_id'
            ;

            $booking['extra'] = $this->findAll($sql, [
              'booking_id' => $booking['booking_id']
            ]);
        }

        return $this->bookingTransformer->fromDb($booking);
    }

    /**
     * Find pickup for date
     *
     * @param DateTime $date
     *
     * @return array
     * @throws DBALException
     */
    public function getPickupByDate(DateTime $date): array
    {
        $params = [
            'start_day' => \DateTime::createFromFormat('Y-m-d H:i:s', ($date->format('Y-m-d 00:00:00')))->getTimestamp(),
            'end_day'   => \DateTime::createFromFormat('Y-m-d H:i:s', ($date->format('Y-m-d 23:59:59')))->getTimestamp()
        ];

        $sql =  'SELECT b.booking_id, b.booking_code, b.pickup_timestamp, b.return_timestamp, b.booking_timestamp,  b.is_block, b.is_cancelled, '.
                'c.*, lp.location_name as pickup_location, lr.location_name as return_location '.
                'FROM idrive_car_rental_bookings b '.
                'INNER JOIN idrive_car_rental_customers c ON c.customer_id = b.customer_id '.
                'INNER JOIN idrive_car_rental_locations lp ON lp.location_code = b.pickup_location_code '.
                'INNER JOIN idrive_car_rental_locations lr ON lr.location_code = b.return_location_code '.
                'WHERE `pickup_timestamp` >= :start_day '.
                'AND `pickup_timestamp` <= :end_day '
        ;

        $sql .= 'ORDER BY b.pickup_timestamp DESC ';

        $bookings = $this->findAll($sql, $params);

        if (!is_array($bookings)) {
            return [];
        }

        return array_map(function($booking) {
            return $this->bookingTransformer->fromDb($booking);
        }, $bookings);
    }

    /**
     * Find pickup for date
     *
     * @param DateTime $date
     *
     * @return array
     * @throws DBALException
     */
    public function getPickupForPeriod(DateTime $dateFrom, DateTime $dateTo): array
    {
        $params = [];
        $params['start_day'] = \DateTime::createFromFormat('Y-m-d H:i:s', ($dateFrom->format('Y-m-d 00:00:00')))->getTimestamp();
        $params['end_day'] = \DateTime::createFromFormat('Y-m-d H:i:s', ($dateTo->format('Y-m-d 23:59:59')))->getTimestamp();

        $sql =  'SELECT b.booking_id, b.booking_code, b.pickup_timestamp, b.return_timestamp, b.booking_timestamp,  b.is_block, b.is_cancelled, '.
                'c.*, lp.location_name as pickup_location, lr.location_name as return_location '.
                'FROM idrive_car_rental_bookings b '.
                'INNER JOIN idrive_car_rental_customers c ON c.customer_id = b.customer_id '.
                'INNER JOIN idrive_car_rental_locations lp ON lp.location_code = b.pickup_location_code '.
                'INNER JOIN idrive_car_rental_locations lr ON lr.location_code = b.return_location_code '.
                'WHERE pickup_timestamp >= :start_day '.
                'AND pickup_timestamp <= :end_day '
        ;

        $sql .= 'ORDER BY b.pickup_timestamp DESC ';

        $bookings = $this->findAll($sql, $params);

        if (!is_array($bookings)) {
            return [];
        }

        return array_map(function($booking) {
            return $this->bookingTransformer->fromDb($booking);
        }, $bookings);
    }

    /**
     * Find retuns for date
     *
     * @param DateTime $date
     *
     * @return array
     * @throws DBALException
     */
    public function getReturnsByDate(DateTime $date): array
    {
        $params = [
          'start_day' => \DateTime::createFromFormat('Y-m-d H:i:s', ($date->format('Y-m-d 00:00:00')))->getTimestamp(),
          'end_day'   => \DateTime::createFromFormat('Y-m-d H:i:s', ($date->format('Y-m-d 23:59:59')))->getTimestamp()
        ];

        $sql =  'SELECT b.booking_id, b.booking_code, b.pickup_timestamp, b.return_timestamp, b.booking_timestamp,  b.is_block, b.is_cancelled, '.
                'c.*, lp.location_name as pickup_location, lr.location_name as return_location '.
                'FROM idrive_car_rental_bookings b '.
                'INNER JOIN idrive_car_rental_customers c ON c.customer_id = b.customer_id '.
                'INNER JOIN idrive_car_rental_locations lp ON lp.location_code = b.pickup_location_code '.
                'INNER JOIN idrive_car_rental_locations lr ON lr.location_code = b.return_location_code '.
                'WHERE `return_timestamp` >= :start_day '.
                'AND `return_timestamp` <= :end_day '
        ;

        $sql .= 'ORDER BY b.return_timestamp DESC ';

        $bookings = $this->findAll($sql, $params);

        if (!is_array($bookings)) {
            return [];
        }

        return array_map(function($booking) {
            return $this->bookingTransformer->fromDb($booking);
        }, $bookings);
    }

    /**
     * Find retuns for date
     *
     * @param DateTime $date
     *
     * @return array
     * @throws DBALException
     */
    public function getReturnsForPeriod(DateTime $dateFrom, DateTime $dateTo): array
    {
        $params = [];
        $params['start_day'] = \DateTime::createFromFormat('Y-m-d H:i:s', ($dateFrom->format('Y-m-d 00:00:00')))->getTimestamp();
        $params['end_day'] = \DateTime::createFromFormat('Y-m-d H:i:s', ($dateTo->format('Y-m-d 23:59:59')))->getTimestamp();


        $sql =  'SELECT b.booking_id, b.booking_code, b.pickup_timestamp, b.return_timestamp, b.booking_timestamp,  b.is_block, b.is_cancelled, '.
                'c.*, lp.location_name as pickup_location, lr.location_name as return_location '.
                'FROM idrive_car_rental_bookings b '.
                'INNER JOIN idrive_car_rental_customers c ON c.customer_id = b.customer_id '.
                'INNER JOIN idrive_car_rental_locations lp ON lp.location_code = b.pickup_location_code '.
                'INNER JOIN idrive_car_rental_locations lr ON lr.location_code = b.return_location_code '.
                'WHERE return_timestamp >= :start_day '.
                'AND return_timestamp <= :end_day '
        ;

        $sql .= 'ORDER BY b.return_timestamp DESC ';

        $bookings = $this->findAll($sql, $params);

        if (!is_array($bookings)) {
            return [];
        }

        return array_map(function($booking) {
            return $this->bookingTransformer->fromDb($booking);
        }, $bookings);
    }

    /**
     * Codes legacy dont le pickup tombe dans la fenêtre jour calendaire [from, to] (timestamps inclusifs).
     * Exclut annulés et blocages.
     *
     * @return string[] booking_code values
     * @throws DBALException
     */
    public function findBookingCodesNeedingPickupReminder(\DateTimeInterface $from, \DateTimeInterface $to): array
    {
        $sql = 'SELECT b.booking_code '
            . 'FROM idrive_car_rental_bookings b '
            . 'WHERE b.pickup_timestamp >= :from_ts '
            . 'AND b.pickup_timestamp <= :to_ts '
            . 'AND b.is_block = 0 '
            . 'AND b.is_cancelled = 0 '
            . 'ORDER BY b.pickup_timestamp ASC';

        $rows = $this->findAll($sql, [
            'from_ts' => $from->getTimestamp(),
            'to_ts' => $to->getTimestamp(),
        ]);

        if (!is_array($rows)) {
            return [];
        }

        return array_values(array_filter(array_map(static function ($row) {
            return $row['booking_code'] ?? null;
        }, $rows)));
    }

    /**
     * Codes legacy dont le retour tombe dans [from, to], pickup déjà effectué (pickup_timestamp <= now).
     *
     * @return string[] booking_code values
     * @throws DBALException
     */
    public function findBookingCodesNeedingReturnReminder(
        \DateTimeInterface $from,
        \DateTimeInterface $to,
        \DateTimeInterface $now
    ): array {
        $sql = 'SELECT b.booking_code '
            . 'FROM idrive_car_rental_bookings b '
            . 'WHERE b.return_timestamp >= :from_ts '
            . 'AND b.return_timestamp <= :to_ts '
            . 'AND b.pickup_timestamp <= :now_ts '
            . 'AND b.is_block = 0 '
            . 'AND b.is_cancelled = 0 '
            . 'ORDER BY b.return_timestamp ASC';

        $rows = $this->findAll($sql, [
            'from_ts' => $from->getTimestamp(),
            'to_ts' => $to->getTimestamp(),
            'now_ts' => $now->getTimestamp(),
        ]);

        if (!is_array($rows)) {
            return [];
        }

        return array_values(array_filter(array_map(static function ($row) {
            return $row['booking_code'] ?? null;
        }, $rows)));
    }

    /**
     * Update car
     *
     * @param BookingReference $booking
     * @param int $pickUpDate
     * @param int $returnDate
     *
     * @return bool
     * @throws \Doctrine\DBAL\DBALException
     */
    public function updateBooking(BookingReference $booking, int $pickUpDate, int $returnDate)
    {
        $param = [
            'pickup_date'   => $pickUpDate,
            'return_date'   => $returnDate,
            'booking_code'  => $booking->getCode()
        ];

        $sql = "UPDATE idrive_car_rental_bookings SET pickup_timestamp = :pickup_date, return_timestamp = :return_date where booking_code = :booking_code";

        return $this->update($sql, $param);
    }

    /**
     * Get bookings with limit from legacy database
     *
     * @param int $page
     * @param null|string $pickupDate
     * @param null|string $returnDate
     * @param null|string $bookedDate
     * @param null|string $keyword
     * @param null|string $renter
     * @param int $numElements
     *
     * @return array
     * @throws \Doctrine\DBAL\DBALException
     */
    public function getLatestBookings(int $count = 5): array
    {
        $sql =  'SELECT b.booking_id, b.booking_code, b.pickup_timestamp, b.return_timestamp, b.booking_timestamp,  b.is_block, b.is_cancelled, '.
                'c.*, lp.location_name as pickup_location, lr.location_name as return_location '.
                'FROM idrive_car_rental_bookings b '.
                'INNER JOIN idrive_car_rental_customers c ON c.customer_id = b.customer_id '.
                'INNER JOIN idrive_car_rental_locations lp ON lp.location_code = b.pickup_location_code '.
                'INNER JOIN idrive_car_rental_locations lr ON lr.location_code = b.return_location_code '
        ;

        $sql .= 'ORDER BY b.booking_timestamp DESC ';
        $sql .= 'LIMIT '. $count. ' ';

        $bookings = $this->findAll($sql);

        if (!is_array($bookings)) {
            return [];
        }

        return array_map(function($booking) {
            $sql = 'SELECT bo.units_booked, i.item_sku, i.item_id, i.model_name, i.item_image_1, i.mileage, i.engine_capacity, '.
                   'm.manufacturer_title, ft.fuel_type_title, bt.body_type_title, tt.transmission_type_title '.
                   'FROM idrive_car_rental_booking_options bo '.
                   'INNER JOIN idrive_car_rental_items i ON i.item_sku = bo.item_sku '.
                   'INNER JOIN idrive_car_rental_manufacturers m ON m.manufacturer_id = i.manufacturer_id '.
                   'LEFT JOIN idrive_car_rental_fuel_types ft ON ft.fuel_type_id = i.fuel_type_id '.
                   'LEFT JOIN idrive_car_rental_body_types bt ON bt.body_type_id = i.body_type_id '.
                   'LEFT JOIN idrive_car_rental_transmission_types tt ON tt.transmission_type_id = i.transmission_type_id '.
                   'WHERE bo.booking_id = :booking_id'
            ;

            $booking['car'] = $this->findOne($sql, [
              'booking_id' => $booking['booking_id']
            ]);

            return $this->bookingTransformer->fromDb($booking);
        }, $bookings);
    }

    /**
     * Get bookings with criteria
     *
     * @param array $criteria
     * @param int $page
     * @param int $itemsPerPage
     * @param string $route
     *
     * @return array
     * @throws \Doctrine\DBAL\DBALException
     */
    public function paginateCollection(array $criteria, int $page, int $itemsPerPage, string $route): array
    {
        $initWhereClause = false;
        $params = [];
        $offset = ($page - 1) * $itemsPerPage;

        $sql =  'SELECT b.booking_id, b.booking_code, b.pickup_timestamp, b.return_timestamp, b.booking_timestamp, b.is_block, b.is_cancelled, '.
                'c.*, lp.location_name as pickup_location, lr.location_name as return_location '.
                'FROM idrive_car_rental_bookings b '.
                'INNER JOIN idrive_car_rental_customers c ON c.customer_id = b.customer_id '.
                'INNER JOIN idrive_car_rental_locations lp ON lp.location_code = b.pickup_location_code '.
                'INNER JOIN idrive_car_rental_locations lr ON lr.location_code = b.return_location_code ';

        if (!empty($criteria['keyword'])) {
            $sql .= 'WHERE b.booking_code LIKE :booking_code ';
            $params['booking_code'] = "%{$criteria['keyword']}%";
            $initWhereClause = true;
        }

        if (!empty($criteria['renterId'])) {
            $joinClause = ($initWhereClause === true) ? 'AND' : 'WHERE';
            $initWhereClause = true;
            $sql .= sprintf('%s c.customer_id = :customer_id ', $joinClause);
            $params['customer_id'] = $criteria['renterId'];
        }

        if (!empty($criteria['status'])) {
            $joinClause = ($initWhereClause === true) ? 'AND' : 'WHERE';
            $initWhereClause = true;
            
            switch ($criteria['status']) {
                case 'pending':
                    $sql .= sprintf('%s b.is_block = 0 AND b.is_cancelled = 0 AND b.booking_timestamp > UNIX_TIMESTAMP(DATE_SUB(NOW(), INTERVAL 2 DAY)) ', $joinClause);
                    break;
                case 'confirmed':
                    $sql .= sprintf('%s b.is_block = 0 AND b.is_cancelled = 0 AND b.booking_timestamp <= UNIX_TIMESTAMP(DATE_SUB(NOW(), INTERVAL 2 DAY)) ', $joinClause);
                    break;
                case 'cancelled':
                    $sql .= sprintf('%s b.is_cancelled = 1 ', $joinClause);
                    break;
                case 'completed':
                    $sql .= sprintf('%s b.return_timestamp < UNIX_TIMESTAMP(NOW()) ', $joinClause);
                    break;
            }
        }

        if (!empty($criteria['vehicleNumber'])) {
            $joinClause = ($initWhereClause === true) ? 'AND' : 'WHERE';
            $initWhereClause = true;
            $sql .= sprintf('%s EXISTS (
                SELECT 1 FROM idrive_car_rental_booking_options bo 
                INNER JOIN idrive_car_rental_items i ON i.item_sku = bo.item_sku 
                WHERE bo.booking_id = b.booking_id AND i.item_sku LIKE :vehicle_number
            ) ', $joinClause);
            $params['vehicle_number'] = "%{$criteria['vehicleNumber']}%";
        }

        if (!empty($criteria['startDate']) && !empty($criteria['endDate'])) {
            $joinClause = ($initWhereClause === true) ? 'AND' : 'WHERE';
            $initWhereClause = true;
            $sql .= sprintf('%s (b.pickup_timestamp BETWEEN :start_date AND :end_date OR b.return_timestamp BETWEEN :start_date AND :end_date) ', $joinClause);
            $params['start_date'] = $criteria['startDate']->getTimestamp();
            $params['end_date'] = $criteria['endDate']->getTimestamp();
        }

        $sql .= 'ORDER BY b.booking_timestamp DESC '.
            'LIMIT '. $itemsPerPage. ' '.
            'OFFSET '.$offset. ' ';

        $bookings = $this->findAll($sql, $params);

        if (!is_array($bookings)) {
            return [];
        }

        return array_map(function($booking) {
            $sql = 'SELECT bo.units_booked, i.item_sku, i.item_id, i.model_name, i.item_image_1, i.mileage, i.engine_capacity, '.
                   'm.manufacturer_title, ft.fuel_type_title, bt.body_type_title, tt.transmission_type_title, pg.price_group_name '.
                   'FROM idrive_car_rental_booking_options bo '.
                   'INNER JOIN idrive_car_rental_items i ON i.item_sku = bo.item_sku '.
                   'INNER JOIN idrive_car_rental_manufacturers m ON m.manufacturer_id = i.manufacturer_id '.
                   'LEFT JOIN idrive_car_rental_fuel_types ft ON ft.fuel_type_id = i.fuel_type_id '.
                   'LEFT JOIN idrive_car_rental_body_types bt ON bt.body_type_id = i.body_type_id '.
                   'LEFT JOIN idrive_car_rental_transmission_types tt ON tt.transmission_type_id = i.transmission_type_id '.
                   'LEFT JOIN idrive_car_rental_price_groups pg ON pg.price_group_id = i.price_group_id '.
                   'WHERE bo.booking_id = :booking_id';

            $booking['car'] = $this->findOne($sql, [
                'booking_id' => $booking['booking_id']
            ]);

            return $this->bookingTransformer->fromDb($booking);
        }, $bookings);
    }

    /**
     * Count bookings with criteria
     *
     * @param array $criteria
     *
     * @return int
     * @throws \Doctrine\DBAL\DBALException
     */
    public function countByCriteria(array $criteria): int
    {
        $initWhereClause = false;
        $params = [];

        $sql =  'SELECT COUNT(b.booking_id) as total '.
                'FROM idrive_car_rental_bookings b '.
                'INNER JOIN idrive_car_rental_customers c ON c.customer_id = b.customer_id '.
                'INNER JOIN idrive_car_rental_locations lp ON lp.location_code = b.pickup_location_code '.
                'INNER JOIN idrive_car_rental_locations lr ON lr.location_code = b.return_location_code ';

        if (!empty($criteria['keyword'])) {
            $sql .= 'WHERE b.booking_code LIKE :booking_code ';
            $params['booking_code'] = "%{$criteria['keyword']}%";
            $initWhereClause = true;
        }

        if (!empty($criteria['renterId'])) {
            $joinClause = ($initWhereClause === true) ? 'AND' : 'WHERE';
            $initWhereClause = true;
            $sql .= sprintf('%s c.customer_id = :customer_id ', $joinClause);
            $params['customer_id'] = $criteria['renterId'];
        }

        if (!empty($criteria['status'])) {
            $joinClause = ($initWhereClause === true) ? 'AND' : 'WHERE';
            $initWhereClause = true;
            
            switch ($criteria['status']) {
                case 'pending':
                    $sql .= sprintf('%s b.is_block = 0 AND b.is_cancelled = 0 AND b.booking_timestamp > UNIX_TIMESTAMP(DATE_SUB(NOW(), INTERVAL 2 DAY)) ', $joinClause);
                    break;
                case 'confirmed':
                    $sql .= sprintf('%s b.is_block = 0 AND b.is_cancelled = 0 AND b.booking_timestamp <= UNIX_TIMESTAMP(DATE_SUB(NOW(), INTERVAL 2 DAY)) ', $joinClause);
                    break;
                case 'cancelled':
                    $sql .= sprintf('%s b.is_cancelled = 1 ', $joinClause);
                    break;
                case 'completed':
                    $sql .= sprintf('%s b.return_timestamp < UNIX_TIMESTAMP(NOW()) ', $joinClause);
                    break;
            }
        }

        if (!empty($criteria['vehicleNumber'])) {
            $joinClause = ($initWhereClause === true) ? 'AND' : 'WHERE';
            $initWhereClause = true;
            $sql .= sprintf('%s EXISTS (
                SELECT 1 FROM idrive_car_rental_booking_options bo 
                INNER JOIN idrive_car_rental_items i ON i.item_sku = bo.item_sku 
                WHERE bo.booking_id = b.booking_id AND i.item_sku LIKE :vehicle_number
            ) ', $joinClause);
            $params['vehicle_number'] = "%{$criteria['vehicleNumber']}%";
        }

        if (!empty($criteria['startDate']) && !empty($criteria['endDate'])) {
            $joinClause = ($initWhereClause === true) ? 'AND' : 'WHERE';
            $initWhereClause = true;
            $sql .= sprintf('%s (b.pickup_timestamp BETWEEN :start_date AND :end_date OR b.return_timestamp BETWEEN :start_date AND :end_date) ', $joinClause);
            $params['start_date'] = $criteria['startDate']->getTimestamp();
            $params['end_date'] = $criteria['endDate']->getTimestamp();
        }

        $result = $this->findOne($sql, $params);
        return (int) $result['total'];
    }

    public function getAllRefs()
    {
        $sql = 'SELECT DISTINCT b.booking_code  as ref FROM idrive_car_rental_bookings b';
        return $this->findAll($sql);
    }

    public function exists(string $reference): bool
    {
        $sql = 'SELECT 1 FROM idrive_car_rental_bookings b WHERE b.booking_code = :reference';

        return $this->findOne($sql, [
            'reference' => $reference
        ]) !== null;
    }
}
