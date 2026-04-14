<?php
namespace App\Service\Payment;

use App\Service\MobipaidService;
use App\Service\Booking\MergedBookingService;

class PaymentByCardService
{

    private $mergedBookingService;
    private $mobipaidService;

    public function __construct(
        MergedBookingService $mergedBookingService,
        MobipaidService $mobipaidService
    ) {
        $this->mergedBookingService = $mergedBookingService;
        $this->mobipaidService = $mobipaidService;
    }


    public function createPaymentByCardAction(
        int $paymentTypeCardValue,
        string $paymentMethod,
        int $insuranceDepositPreAuthAmount,
        string $bookingRef
    ): array
    {
        $bookingInfo = $this->mergedBookingService->getBookingInfo($bookingRef);
        $email = $bookingInfo->getRenter()->getEmail();
        $currency = "EUR";

        $linkPayment = null;
        $linkPreAuth = null;

        if ($paymentTypeCardValue && $paymentTypeCardValue > 0) {
            $result = $this->mobipaidService->createPayment(
                $bookingRef,
                intval($paymentTypeCardValue),
                $email,
                $currency,
                "DB"
            );
            $linkPayment = $result['full_response']['short_url'] ?? null;
            $mobipaidPaymentAmount = $result['full_response']['amount'] ?? null;
        }

        if ($paymentMethod === 'online' && $insuranceDepositPreAuthAmount > 0) {
            $result = $this->mobipaidService->createPayment(
                $bookingRef,
                $insuranceDepositPreAuthAmount,
                $email,
                $currency,
                "PA"
            );
            $linkPreAuth = $result['full_response']['short_url'] ?? null;
            $mobipaidPreAuthAmount = $result['full_response']['amount'] ?? null;
        }

        return [
            'linkPayment' => $linkPayment,
            'linkPreAuth' => $linkPreAuth,
            'mobipaidPaymentAmount' => $mobipaidPaymentAmount ?? null,
            'mobipaidPreAuthAmount' => $mobipaidPreAuthAmount ?? null,
        ];
    }
}
