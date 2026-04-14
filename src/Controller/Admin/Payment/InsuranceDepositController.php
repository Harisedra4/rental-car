<?php

namespace App\Controller\Admin\Payment;

use App\Entity\Payment\InsuranceDeposit;
use App\Repository\Payment\InsuranceDepositRepository;
use App\Service\Booking\MergedBookingService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Annotation\Route;

class InsuranceDepositController extends AbstractController
{
    /**
     * @var EntityManagerInterface
     */
    private $entityManager;

    /**
     * @var InsuranceDepositRepository
     */
    private $insuranceDepositRepository;

    /**
     * @var MergedBookingService
     */
    private $mergedBookingService;

    public function __construct(
        EntityManagerInterface $entityManager,
        InsuranceDepositRepository $insuranceDepositRepository,
        MergedBookingService $mergedBookingService
    ) {
        $this->entityManager = $entityManager;
        $this->insuranceDepositRepository = $insuranceDepositRepository;
        $this->mergedBookingService = $mergedBookingService;
    }

    /**
     * @Route("/booking/{bookingRef}/insurance-deposit/update", name="admin_insurance_deposit_update", methods={"POST"})
     *
     * @param string $bookingRef
     * @param Request $request
     * @return JsonResponse
     */
    public function updateAction(string $bookingRef, Request $request): JsonResponse
    {
        try {
            // Verify booking exists
            $bookingInfo = $this->mergedBookingService->getBookingInfo($bookingRef);
            if (!$bookingInfo) {
                return new JsonResponse(['error' => 'Booking not found'], 404);
            }

            // Get or create InsuranceDeposit entity
            // Note: You may need to add a bookingRef field or relation to InsuranceDeposit entity
            // For now, we'll use a workaround by storing it in a way that can be retrieved
            // If you have a relation with Payment, you can use: $bookingInfo->getCommonBooking()->getPayment()
            
            // Try to find existing InsuranceDeposit
            // TODO: You'll need to add a method to find by bookingRef in the repository
            // For now, creating new one each time (you should modify this based on your entity structure)
            $insuranceDeposit = $this->findOrCreateInsuranceDeposit($bookingRef);

            // Get JSON data from request
            $data = json_decode($request->getContent(), true);

            if ($data === null) {
                return new JsonResponse(['error' => 'Invalid JSON data'], 400);
            }

            // Update claim information
            $claimOption = $data['claimOption'] ?? 'no-claim';
            $insuranceDeposit->setIsClaimed($claimOption === 'claim');
            
            if ($claimOption === 'claim' && isset($data['claimedAmount'])) {
                $insuranceDeposit->setClaimedAmount($data['claimedAmount']); // Store as decimal
            } else {
                $insuranceDeposit->setClaimedAmount(null);
            }

            // Update payment methods data
            $paymentMethods = $data['paymentMethods'] ?? [];

            foreach ($paymentMethods as $method) {
                $methodKey = $method['key'] ?? '';
                $isSelected = $method['selected'] ?? false;
                $preAuthorized = isset($method['preAuthorized']) ? $method['preAuthorized'] : 0; // Store as decimal
                $released = isset($method['released']) ? $method['released'] : 0; // Store as decimal

                switch ($methodKey) {
                    case 'cash':
                        $insuranceDeposit->setByCash($isSelected);
                        $insuranceDeposit->setByCashPreAuthorisedAmmount($isSelected ? $preAuthorized : null);
                        $insuranceDeposit->setByCashReleasedAmount($isSelected ? $released : null);
                        break;
                    case 'card':
                        $insuranceDeposit->setByCard($isSelected);
                        $insuranceDeposit->setByCardPreAuthorisedAmount($isSelected ? $preAuthorized : null);
                        $insuranceDeposit->setByCardReleasedAmount($isSelected ? $released : null);
                        break;
                    case 'online':
                        $insuranceDeposit->setByOnline($isSelected);
                        $insuranceDeposit->setByOnlinePreAuthorisedAmount($isSelected ? $preAuthorized : null);
                        $insuranceDeposit->setByOnlineReleasedAmount($isSelected ? $released : null);
                        break;
                }
            }

            // Save to database
            $this->entityManager->persist($insuranceDeposit);
            $this->entityManager->flush();


            return new JsonResponse([
                'success' => true,
                'message' => 'Insurance deposit updated successfully',
                'data' => $this->serializeInsuranceDeposit($insuranceDeposit)
            ]);

        } catch (\Exception $e) {
            return new JsonResponse([
                'error' => 'An error occurred: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * @Route("/booking/{bookingRef}/insurance-deposit/get", name="admin_insurance_deposit_get", methods={"GET"})
     *
     * @param string $bookingRef
     * @return JsonResponse
     */
    public function getAction(string $bookingRef): JsonResponse
    {
        try {
            // Verify booking exists
            $bookingInfo = $this->mergedBookingService->getBookingInfo($bookingRef);
            if (!$bookingInfo) {
                return new JsonResponse(['error' => 'Booking not found'], 404);
            }

            $insuranceDeposit = $this->findInsuranceDeposit($bookingRef);

            if (!$insuranceDeposit) {
                return new JsonResponse([
                    'data' => null,
                    'message' => 'No insurance deposit record found'
                ]);
            }

            return new JsonResponse([
                'success' => true,
                'data' => $this->serializeInsuranceDeposit($insuranceDeposit)
            ]);

        } catch (\Exception $e) {
            return new JsonResponse([
                'error' => 'An error occurred: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Find or create InsuranceDeposit for booking
     */
    private function findOrCreateInsuranceDeposit(string $bookingRef): InsuranceDeposit
    {
        $insuranceDeposit = $this->findInsuranceDeposit($bookingRef);
        
        if (!$insuranceDeposit) {
            $insuranceDeposit = new InsuranceDeposit();
            $insuranceDeposit->setBookingRef($bookingRef);
        }
        
        return $insuranceDeposit;
    }

    /**
     * Find InsuranceDeposit by bookingRef
     */
    private function findInsuranceDeposit(string $bookingRef): ?InsuranceDeposit
    {
        return $this->insuranceDepositRepository->findOneBy(['bookingRef' => $bookingRef]);
    }

    /**
     * Serialize InsuranceDeposit to array for JSON response
     */
    private function serializeInsuranceDeposit(InsuranceDeposit $insuranceDeposit): array
    {
        return [
            'isClaimed' => $insuranceDeposit->getIsClaimed(),
            'claimedAmount' => $insuranceDeposit->getClaimedAmount() ? (float)$insuranceDeposit->getClaimedAmount() : null,
            'cash' => [
                'selected' => $insuranceDeposit->getByCash(),
                'preAuthorized' => $insuranceDeposit->getByCashPreAuthorisedAmmount() ? (float)$insuranceDeposit->getByCashPreAuthorisedAmmount() : null,
                'released' => $insuranceDeposit->getByCashReleasedAmount() ? (float)$insuranceDeposit->getByCashReleasedAmount() : null,
            ],
            'card' => [
                'selected' => $insuranceDeposit->getByCard(),
                'preAuthorized' => $insuranceDeposit->getByCardPreAuthorisedAmount() ? (float)$insuranceDeposit->getByCardPreAuthorisedAmount() : null,
                'released' => $insuranceDeposit->getByCardReleasedAmount() ? (float)$insuranceDeposit->getByCardReleasedAmount() : null,
            ],
            'online' => [
                'selected' => $insuranceDeposit->getByOnline(),
                'preAuthorized' => $insuranceDeposit->getByOnlinePreAuthorisedAmount() ? (float)$insuranceDeposit->getByOnlinePreAuthorisedAmount() : null,
                'released' => $insuranceDeposit->getByOnlineReleasedAmount() ? (float)$insuranceDeposit->getByOnlineReleasedAmount() : null,
            ],
        ];
    }
}

