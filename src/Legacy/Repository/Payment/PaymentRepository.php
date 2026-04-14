<?php

namespace App\Legacy\Repository\Payment;


use App\Legacy\Entity\Payment\Payment;
use App\Legacy\Repository\AbstractRepository;
use App\Legacy\Service\Database\Connector;
use App\Legacy\Transformer\Payment\PaymentTransformer;

class PaymentRepository extends AbstractRepository
{
    /**
     * @var PaymentTransformer $paymentTransformer
     */
    protected $paymentTransformer;

    public function __construct(
        Connector $databaseConnector,
        PaymentTransformer $paymentTransformer
    ) {
        parent::__construct($databaseConnector);
        $this->paymentTransformer = $paymentTransformer;
    }

    public function findPayment(string $bookingReference): ?Payment
    {
        $sql =  'SELECT b.booking_code, b.booking_id, '.
            'p.grand_total, p.total_pay_now, p.total_pay_later '.
            'FROM idrive_car_rental_bookings b '.
            'INNER JOIN idrive_car_rental_invoices p ON p.booking_id = b.booking_id '.
            'WHERE b.booking_code = :booking_code'
        ;

        $payment = $this->findOne($sql, [
            'booking_code' => $bookingReference
        ]);

        if (!$payment) {
            return null;
        }

        return $this->paymentTransformer->fromDb($payment);
    }
}
