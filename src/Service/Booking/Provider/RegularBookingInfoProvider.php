<?php

namespace App\Service\Booking\Provider;

use App\Model\Booking\BookingInfo;
use App\Model\Booking\RegularBookingInfo;
use App\Repository\Booking\BookingStatusRepository;
use App\Service\Booking\BookingInfoProviderInterface;
use App\Service\Booking\BookingStatusSyncService;
use App\Legacy\Repository\Booking\BookingRepository;
use App\Service\Booking\RetrieveBookingManager;
use App\Wp\Entity\IdriveCarRentalItems;
use Doctrine\Persistence\ManagerRegistry;

class RegularBookingInfoProvider implements BookingInfoProviderInterface
{

    /**
     * @var BookingRepository
     */
    private $bookingRepository;
    /**
     * @var BookingStatusRepository
     */
    private $bookingStatusRepository;
    /**
     * @var BookingStatusSyncService
     */
    private $statusSyncService;
    /**
     * @var RetrieveBookingManager
     */
    private $retrieveBookingManager;
    /**
     * @var ManagerRegistry
     */
    private $registry;

    public function __construct(
        BookingRepository       $bookingRepository,
        BookingStatusRepository $bookingStatusRepository,
        BookingStatusSyncService $statusSyncService,
        RetrieveBookingManager $retrieveBookingManager,
        ManagerRegistry $registry
    ) {
        $this->bookingRepository = $bookingRepository;
        $this->bookingStatusRepository = $bookingStatusRepository;
        $this->statusSyncService = $statusSyncService;
        $this->retrieveBookingManager = $retrieveBookingManager;
        $this->registry = $registry;
    }

    public function supports(string $reference): bool
    {
        return $this->bookingRepository->exists($reference); // méthode à créer
    }

    public function getBookingInfo(string $reference): ?BookingInfo
    {
        // 1. Charger le booking WordPress
        $booking = $this->bookingRepository->findBooking($reference, 'full');
        if (!$booking) {
            return null;
        }

        // 2. Créer le BookingInfo (sans statut, sera injecté après)
        $regularBookingInfo = new RegularBookingInfo($booking);

        // 3. Gérer le BookingStatus (lazy migration + synchronisation)
        // Cette méthode va soit créer le BookingStatus s'il n'existe pas (lazy migration)
        // soit le synchroniser avec WordPress s'il existe déjà
        $bookingStatus = $this->statusSyncService->getOrCreateBookingStatus($reference, $booking);

        // 4. Appliquer le statut au BookingInfo
        $regularBookingInfo->setBookingStatus($bookingStatus->getStatus());
        $regularBookingInfo->setStatus($bookingStatus->getStatus());

        // 5. Charger les attachments (inchangé)
        $attachments = [];
        $attachments['driver1'] = $this->retrieveBookingManager->getAttachments($reference);
        if ($regularBookingInfo->getBooking()->hasExtraDriver()) {
            $attachments['driver2'] = $this->retrieveBookingManager->getAttachments($reference, 2);
        }
        $regularBookingInfo->setAttachments($attachments);

        // 6. Charger le type de véhicule (inchangé)
        $wpEntityManager = $this->registry->getManager('wp');
        $vehicleType = $wpEntityManager->getRepository(IdriveCarRentalItems::class)->findOneBy(['itemSku' => $booking->getCar()->getCarReference()->getCode()]);
        $regularBookingInfo->setVehType($vehicleType);

        return $regularBookingInfo;
    }
}