<?php

namespace App\Service\Booking\Closure;

use App\Model\Booking\BookingInfo;
use App\Repository\Payment\InsuranceDepositRepository;
use App\Repository\TermsConditions\TermsRepository;
use App\Service\Renter\RenterManager;
use App\Service\Terms\TermsSplitterService;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;

class BookingAgreementDataProvider
{
    /**
     * @var TermsRepository
     */
    private $termsRepository;

    /**
     * @var TermsSplitterService
     */
    private $termsSplitterService;

    /**
     * @var RenterManager
     */
    private $renterManager;

    /**
     * @var InsuranceDepositRepository
     */
    private $insuranceDepositRepository;

    /**
     * @var UrlGeneratorInterface
     */
    private $urlGenerator;

    /**
     * @var string
     */
    private $projectDir;

    public function __construct(
        TermsRepository $termsRepository,
        TermsSplitterService $termsSplitterService,
        RenterManager $renterManager,
        InsuranceDepositRepository $insuranceDepositRepository,
        UrlGeneratorInterface $urlGenerator,
        string $kernelProjectDir
    ) {
        $this->termsRepository = $termsRepository;
        $this->termsSplitterService = $termsSplitterService;
        $this->renterManager = $renterManager;
        $this->insuranceDepositRepository = $insuranceDepositRepository;
        $this->urlGenerator = $urlGenerator;
        $this->projectDir = $kernelProjectDir;
    }

    /**
     * Prépare toutes les données nécessaires pour le PDF de l'agreement
     *
     * @param BookingInfo $bookingInfo
     * @return array
     */
    public function provideData(BookingInfo $bookingInfo): array
    {
        $commonBooking = $bookingInfo->getCommonBooking();
        $renter = $bookingInfo->getRenter();

        // Terms
        $terms = $this->termsRepository->findAll();
        $termsSplitIndex = $this->termsSplitterService->calculateSplitIndex($terms);

        // QR Code
        $qrCodePath = null;
        if ($renter) {
            $qrCodePath = $this->renterManager->getRenterQRCodePath(
                $renter->getEncodedId(),
                $this->urlGenerator->generate(
                    'vendor_transaction_add',
                    ['renterId' => $renter->getEncodedId()],
                    UrlGeneratorInterface::ABSOLUTE_URL
                )
            );
        }

        // Car Diagram
        $carDiagramBase64 = $this->getCarDiagramBase64();

        // Signatures
        $pickupSignature = $commonBooking && $commonBooking->getPickup()
            ? $commonBooking->getPickup()->getSignature()
            : null;
        $returnSignature = $commonBooking && $commonBooking->getReturns()
            ? $commonBooking->getReturns()->getSignature()
            : null;

        // Payment
        $payment = $commonBooking && $commonBooking->getPayment()
            ? $commonBooking->getPayment()
            : null;

        // Insurance Deposit
        $insuranceDeposit = $this->insuranceDepositRepository->findOneBy([
            'bookingRef' => $bookingInfo->getReference()
        ]);

        return [
            'bookingInfo' => $bookingInfo,
            'commonBooking' => $commonBooking,
            'terms' => $terms,
            'termsSplitIndex' => $termsSplitIndex,
            'qrCodePath' => $qrCodePath,
            'carDiagramPath' => $carDiagramBase64,
            'pickupSignature' => $pickupSignature,
            'returnSignature' => $returnSignature,
            'payment' => $payment,
            'insuranceDeposit' => $insuranceDeposit,
            'isPdf' => true
        ];
    }

    /**
     * @return string|null
     */
    private function getCarDiagramBase64(): ?string
    {
        $carDiagramFilePath = $this->projectDir . '/public/assets/img/agreement/car.png';

        if (!file_exists($carDiagramFilePath)) {
            return null;
        }

        $imageData = file_get_contents($carDiagramFilePath);
        return 'data:image/png;base64,' . base64_encode($imageData);
    }
}