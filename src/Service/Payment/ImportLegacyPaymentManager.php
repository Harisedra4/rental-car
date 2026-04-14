<?php

namespace App\Service\Payment;


use App\Entity\Booking\Booking;
use App\Entity\Payment\Payment;
use App\Entity\Payment\PaymentItem;
use App\Legacy\Entity\Payment\Payment as LegacyPayment;
use App\Legacy\Repository\Payment\PaymentRepository as LegacyPaymentRepository;
use App\Repository\Booking\BookingRepository;
use Doctrine\ORM\EntityManagerInterface;

class ImportLegacyPaymentManager
{
    /**
     * @var EntityManagerInterface $entityManager
     */
    protected $entityManager;

    /**
     * @var BookingRepository $bookingRepository
     */
    protected $bookingRepository;

    /**
     * @var LegacyPaymentRepository $legacyPaymentRepository
     */
    protected $legacyPaymentRepository;

    /**
     * PaymentController constructor.
     *
     * @param EntityManagerInterface $entityManager
     * @param BookingRepository $bookingRepository
     * @param LegacyPaymentRepository $legacyPaymentRepository
     */
    public function __construct(
        EntityManagerInterface $entityManager,
        BookingRepository $bookingRepository,
        LegacyPaymentRepository $legacyPaymentRepository
    ) {
        $this->entityManager = $entityManager;
        $this->bookingRepository = $bookingRepository;
        $this->legacyPaymentRepository = $legacyPaymentRepository;
    }

    /**
     * Import payment from legacy
     *
     * @param string $bookingRef
     * @return bool
     */
    public function importPayment(string $bookingRef): bool
    {
        $booking = $this->bookingRepository->findOneBy([
            'reference' => $bookingRef
        ]);

        if (
            !$booking ||
            !is_null($booking->getPayment())) {
            return false;
        }

        /**
         * @var LegacyPayment $legacyPayment
         */
        $legacyPayment = $this->legacyPaymentRepository->findPayment($bookingRef);

        $payment = $this->createNewPayment($booking);

        $this->entityManager->persist($payment);

        if (!is_null($legacyPayment)) {
            $payment
                ->setBalance($legacyPayment->getBalance())
                ->setDeposit($legacyPayment->getDeposit())
                ->setDue($legacyPayment->getDue())
            ;

            $paymentItem = new PaymentItem();
            $paymentItem
                ->setPayment($payment)
                ->setTitle(PaymentItem::PAYMENT_ITEM_BOOKING)
                ->setQuantity(1)
                ->setRate($legacyPayment->getBalance())
                ->setTotalAmount($legacyPayment->getBalance())
            ;

            $this->entityManager->persist($paymentItem);
        }

        $this->entityManager->flush();

        return true;
    }

    /**
     * Create new payment
     *
     * @param Booking $booking
     * @return Payment
     */
    private function createNewPayment(Booking $booking): Payment
    {
        $payment = new Payment();
        $payment
            ->setBooking($booking)
            ->setBalance(0)
            ->setDeposit(0)
            ->setDue(0)
            ->setPaymentTypeCard(0)
            ->setPaymentTypeCash(0)
            ->setPaymentTypeCheque(0)
        ;

        return $payment;
    }
}
