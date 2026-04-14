<?php

namespace App\Controller;

use App\Repository\PaymentLinkRepository;
use App\Repository\Payment\InsuranceDepositRepository;
use App\Service\Payment\PaymentChargeableViewBuilder;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class PaymentController extends AbstractController
{
    private $paymentLinkRepository;
    private $insuranceDepositRepository;
    private $paymentChargeableViewBuilder;

    public function __construct(
        PaymentLinkRepository $paymentLinkRepository,
        InsuranceDepositRepository $insuranceDepositRepository,
        PaymentChargeableViewBuilder $paymentChargeableViewBuilder
    ) {
        $this->paymentLinkRepository = $paymentLinkRepository;
        $this->insuranceDepositRepository = $insuranceDepositRepository;
        $this->paymentChargeableViewBuilder = $paymentChargeableViewBuilder;
    }

    /**
     * @Route("/public/payment/{uuid}", name="public_payment_link")
     */
    public function viewPaymentLink(string $uuid): Response
    {
        $paymentLink = $this->paymentLinkRepository->findByUuid($uuid);

        if (!$paymentLink || !$paymentLink->isActive()) {
            throw $this->createNotFoundException('Payment link not found or inactive');
        }

        // Get Payment and InsuranceDeposit data
        $payment = null;
        $insuranceDeposit = null;
        $booking = $paymentLink->getBooking();
        
        if ($booking) {
            $commonBooking = $booking->getCommonBooking();
            if ($commonBooking) {
                $payment = $commonBooking->getPayment();
                $insuranceDeposit = $this->insuranceDepositRepository->findOneBy(['bookingRef' => $booking->getReference()]);
            }
        }

        $chargeable = $this->paymentChargeableViewBuilder->buildFromPayment($payment);

        return $this->render('public/payment_link.html.twig', [
            'paymentLink' => $paymentLink,
            'payment' => $payment,
            'chargeable' => $chargeable,
            'insuranceDeposit' => $insuranceDeposit,
        ]);
    }
}
