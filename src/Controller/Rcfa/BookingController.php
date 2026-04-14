<?php

namespace App\Controller\Rcfa;

use App\Constant\BookingStatus;
use App\DTO\Pagination\Pagination;
use App\Entity\Vehicle\BusinessLead;
use App\Legacy\Repository\Renter\RenterRepository as LegacyRenterRepository;
use App\Repository\Booking\RenterRepository;
use App\Repository\Partner\PartnerRepository;
use App\Repository\UserRepository;
use App\Service\Booking\MergedBookingsPaginator;
use App\Service\Representative\RepresentativeProviderResolver;
use DateTime;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;
use Symfony\Component\Routing\Annotation\Route;

/**
 * @Route("/rcfa", name="rcfa_booking_")
 */
class BookingController extends AbstractController
{
    private $mergedBookingsPaginator;
    private $legacyRenterRepository;
    private $renterRepository;
    private $representativeProviderResolver;
    private $partnerRepository;

    public function __construct(
        MergedBookingsPaginator $mergedBookingsPaginator,
        LegacyRenterRepository  $legacyRenterRepository,
        RenterRepository        $renterRepository,
        RepresentativeProviderResolver $representativeProviderResolver,
        PartnerRepository $partnerRepository
    )
    {
        $this->mergedBookingsPaginator = $mergedBookingsPaginator;
        $this->legacyRenterRepository = $legacyRenterRepository;
        $this->renterRepository = $renterRepository;
        $this->representativeProviderResolver = $representativeProviderResolver;
        $this->partnerRepository = $partnerRepository;
    }

    /**
     * @Route("/list/{page<\d+>?1}", name="list")
     */
    public function list($page, Request $request): Response
    {
        $currentUser = $this->getUser();
        if (!$currentUser instanceof BusinessLead) {
            throw new AccessDeniedHttpException('Only RCFA can access this page');
        };

        $dateRange = $request->get('dateRange');
        $keyword = $request->get('keyword');
        $renterId = $request->get('renterId');
        $bookingStatus = $request->get('bookingStatus');
        $vehicleNumber = $request->get('vehicleNumber');
        $partnerId = $request->get('partnerId');
        $partnerId = ($partnerId === '' || $partnerId === null) ? null : (int) $partnerId;
        $representativeId = $request->get('representativeId');
        $representativeId = ($representativeId === '' || $representativeId === null)
            ? null
            : (int) $representativeId;
        $assignment = $request->get('assignment');


        $startDate = null;
        $endDate = null;

        if ($dateRange) {
            $dates = explode(' - ', $dateRange);
            if (count($dates) === 2) {
                $startDate = DateTime::createFromFormat('d/m/Y', $dates[0]);
                $endDate = DateTime::createFromFormat('d/m/Y', $dates[1]);
            }
        } else {
            // Set default date range if none provided
            $startDate = new DateTime('yesterday');
            $endDate = new DateTime('+60 days');
            $dateRange = $startDate->format('d/m/Y') . ' - ' . $endDate->format('d/m/Y');
        }

        // Get bookings with BusinessLead filter
        $bookings = $this->mergedBookingsPaginator->getPaginatedMergedBookings(
            $page,
            $startDate,
            $endDate,
            $keyword,
            $renterId,
            $bookingStatus,
            $vehicleNumber,
            $partnerId,
            $currentUser->getId(),// BusinessLead ID filter
            20, // ItemsPerPage
            $representativeId,
            $assignment
        );
        // Get all renters (both types)
        $legacyRenters = $this->legacyRenterRepository->findAllRenters();
        $newRenters = $this->renterRepository->findAll();

        // Combine and format renters for the dropdown
        $renters = [];

        // Add legacy renters
        foreach ($legacyRenters as $renter) {
            $renters[] = [
                'id' => 'legacy_' . $renter->getId(),
                'name' => $renter->getLastName() . ' ' . $renter->getFirstName(),
                'email' => $renter->getEmail(),
                'type' => 'legacy'
            ];
        }

        // Add new renters
        foreach ($newRenters as $renter) {
            $renters[] = [
                'id' => 'new_' . $renter->getId(),
                'name' => $renter->getSurname() . ' ' . $renter->getOtherName(),
                'email' => $renter->getEmail(),
                'type' => 'new'
            ];
        }

        usort($renters, function ($a, $b) {
            return strcmp($a['name'], $b['name']);
        });

        $bookingStatusOptions = BookingStatus::ALL_STATUSES;

        // Partners (rental car partners)
        $partners = $this->partnerRepository->findAll();

        $representativeEntities = $this->representativeProviderResolver->getRepresentatives($currentUser);

        $representatives = [];
        foreach ($representativeEntities as $rep) {
            $representatives[] = [
                'id' => $rep->getId(),
                'name' => $rep->getName(),
                'email' => $rep->getEmail(),
            ];
        }

        return $this->render('rcfa/page/booking/list.html.twig', [
            'bookings' => $bookings,
            'renters' => $renters,
            'representatives' => $representatives,
            'filters' => [
                'dateRange' => $dateRange,
                'keyword' => $keyword,
                'renterId' => $renterId,
                'bookingStatus' => $bookingStatus,
                'vehicleNumber' => $vehicleNumber,
                'partnerId' => $partnerId,
                'representativeId' => $representativeId,
                'assignment' => $assignment,
            ],
            'bookingStatusOptions' => $bookingStatusOptions,
            'partners' => $partners
        ]);
    }
}