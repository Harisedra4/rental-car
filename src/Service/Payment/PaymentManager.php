<?php

namespace App\Service\Payment;


use App\Entity\Booking\Billing;
use App\Entity\Payment\Payment;
use App\Entity\Payment\PaymentItem;
use App\Legacy\Repository\Payment\PaymentRepository as LegacyPaymentRepository;
use App\Model\Booking\BookingInfo;
use App\Model\Booking\ManualBookingInfo;
use App\Service\Payment\Resolver\PaymentItemInitializerResolver;
use Doctrine\ORM\EntityManagerInterface;

class PaymentManager
{

    /**
     * @var EntityManagerInterface $entityManager
     */
    protected $entityManager;

    /**
     * @var LegacyPaymentRepository $legacyPaymentRepository
     */
    protected $legacyPaymentRepository;

    /**
     * @var PaymentItemInitializerResolver
     */
    private $paymentItemInitializerResolver;

    /**
     * @param EntityManagerInterface $entityManager
     * @param LegacyPaymentRepository $legacyPaymentRepository
     * @param PaymentItemInitializerResolver $paymentItemInitializerResolver
     */
    public function __construct(
        EntityManagerInterface         $entityManager,
        LegacyPaymentRepository        $legacyPaymentRepository,
        PaymentItemInitializerResolver $paymentItemInitializerResolver
    )
    {
        $this->entityManager = $entityManager;
        $this->legacyPaymentRepository = $legacyPaymentRepository;
        $this->paymentItemInitializerResolver = $paymentItemInitializerResolver;
    }

    /**
     * @param BookingInfo $bookingInfo
     * @return Payment
     */
    public function initialisePayment(BookingInfo $bookingInfo): Payment
    {
        $booking = $bookingInfo->getCommonBooking();

        $payment = new Payment();
        $payment
            ->setBooking($booking)
            ->setAtDesk(0)
            ->setAdminFee(0)
            ->setDigiPlatformFee(0)
            ->setBrandFee(0)
            ->setRcfaFee(0)
            ->setToServiceProvider(0)
            ->setToCarSupplier(0)
            ->setPaymentMethod(null)
            ->setPaymentAmount(null);

        if ($bookingInfo instanceof ManualBookingInfo) {
            $manualBooking = $bookingInfo->getBooking();
            $billing = $manualBooking ? $manualBooking->getBilling() : null;

            if ($billing) {
                self::updatePaymentFieldsFromBilling($payment, $billing);
            }
        }

        $this->entityManager->persist($payment);

        $payment = $this->initializePaymentItems($payment, $bookingInfo);

        $this->entityManager->flush();

        return $payment;
    }

    /**
     * Update payment fields from billing based on the selected payment method.
     * If no payment method is selected, defaults to 'pos' for initialization.
     *
     * @param Payment $payment
     * @param Billing $billing
     * @param string|null $paymentMethod Optional payment method ('mur', 'pos', 'online', 'eur')
     * @return void
     */
    public static function updatePaymentFieldsFromBilling(Payment $payment, Billing $billing, ?string $paymentMethod = null): void
    {
        // Use payment method from payment entity if not provided
        $channel = $paymentMethod ?? $payment->getPaymentMethod() ?? 'pos';

        // Calculate based on selected channel
        $paymentAtDesk = $billing->getPayAtDeskShareForChannel($channel);
        $extrasSubTotal = $billing->sumExtrasAmountForChannel($channel);

        // Calculate disbursement fees based on selected channel
        $rcfaFee = $billing->getDisbursementRcfaAmountForChannel($channel);
        $digiFee = $billing->getDisbursementDigiAmountForChannel($channel);
        $brandFee = $billing->getDisbursementBrandAmountForChannel($channel);
        $adminFee = round($digiFee + $brandFee, 2);

        // Calculate amount to car supplier
        $toCarSupplier = round($paymentAtDesk - $extrasSubTotal - $rcfaFee - $adminFee, 2);

        $payment
            ->setAtDesk(round($paymentAtDesk, 2))
            ->setRcfaFee($rcfaFee)
            ->setDigiPlatformFee($digiFee)
            ->setBrandFee($brandFee)
            ->setAdminFee($adminFee)
            ->setToServiceProvider(round($extrasSubTotal, 2))
            ->setToCarSupplier($toCarSupplier);
    }

    public function initializePaymentItems(Payment $payment, BookingInfo $bookingInfo): Payment
    {
        foreach (Payment::PAYMENT_ITEMS as $paymentItemTitle) {
            $paymentItem = new PaymentItem();
            $paymentItem->setTitle($paymentItemTitle)
                ->setRate(0)
                ->setQuantity(0)
                ->setPayment($payment);

            $paymentItem = $this->paymentItemInitializerResolver->resolve(
                $bookingInfo,
                $paymentItem,
                $paymentItemTitle
            );

            $payment->addItem($paymentItem);
            $this->entityManager->persist($paymentItem);
        }

        return $payment;
    }

}
