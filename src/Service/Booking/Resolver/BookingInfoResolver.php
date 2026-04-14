<?php

namespace App\Service\Booking\Resolver;

use App\Model\Booking\BookingInfo;
use App\Repository\Booking\BookingRepository;
use App\Repository\PaymentLinkRepository;
use App\Repository\Vehicle\VehicleOccupationRepository;
use App\Service\Booking\BookingInfoProviderInterface;
use Doctrine\ORM\EntityManagerInterface;

class BookingInfoResolver
{
    /** @var BookingInfoProviderInterface[] */
    private $providers;
    private $vehicleOccupationRepository;
    /**
     * @var BookingRepository
     */
    private $bookingRepository;
    /**
     * @var EntityManagerInterface
     */
    private $entityManager;

    /**
     * @var PaymentLinkRepository
     */
    private $paymentLinkRepository;

    public function __construct(
        iterable $providers,
        VehicleOccupationRepository $vehicleOccupationRepository,
        BookingRepository $bookingRepository,
        EntityManagerInterface $entityManager,
        PaymentLinkRepository $paymentLinkRepository
    ){
        $this->providers = $providers;
        $this->vehicleOccupationRepository = $vehicleOccupationRepository;
        $this->bookingRepository = $bookingRepository;
        $this->entityManager = $entityManager;
        $this->paymentLinkRepository = $paymentLinkRepository;
    }

    public function resolve(string $reference): ?BookingInfo
    {
        foreach ($this->providers as $provider) {
            if ($provider->supports($reference)) {
                $bookingInfo = $provider->getBookingInfo($reference);
                if (!$bookingInfo) {
                    continue;
                }


                $vehicleOccupation = $this->vehicleOccupationRepository->findOneBy(['bookingReference' => $reference]);
                $vehicle = $vehicleOccupation && $vehicleOccupation->getVehicle() ? $vehicleOccupation->getVehicle() : null;

                if ($vehicle) {
                    $bookingInfo->setVehicle($vehicle);
                }

                $paymentLink = $this->paymentLinkRepository->findOneBy(['bookingRef' => $reference]);
                if ($paymentLink) {
                    $bookingInfo->setPaymentLink($paymentLink);
                }



                return $bookingInfo;
            }
        }

        return null;
    }
}