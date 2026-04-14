<?php

namespace App\Controller\Admin;

use App\Model\Booking\BookingInfo;
use App\Repository\Booking\BookingRepository;
use App\Repository\Booking\RenterRepository;
use App\Repository\Partner\PartnerRepository;
use App\Repository\Vehicle\BusinessLeadRepository;
use App\Service\Booking\MergedBookingService;
use App\Service\Representative\RepresentativeProviderResolver;
use DateTime;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;


class AgreementController extends AbstractController
{
    /**
     * @Route("/agreements", name="admin_agreement")
     */
    public function index(
        Request $request,
        BookingRepository $bookingRepository,
        MergedBookingService $mergedBookingService,
        RenterRepository $renterRepository,
        PartnerRepository $partnerRepository,
        BusinessLeadRepository $businessLeadRepository,
        RepresentativeProviderResolver $representativeProviderResolver
    ): Response
    {
        $reference = $request->query->get('reference');
        $renterId  = $request->query->get('filter-renter');
        $checkedOutDateRange = $request->query->get('checkedOutDateRange');
        $checkedInDateRange  = $request->query->get('checkedInDateRange');
        $partnerId = $request->query->get('partnerId');
        $rcfaId    = $request->query->get('rcfaId');
        $repId     = $request->query->get('repId');
        $vehicleNumber = $request->query->get('vehicleNumber');

        $partnerId = ($partnerId === '' || $partnerId === null) ? null : (int) $partnerId;
        $rcfaId    = ($rcfaId === '' || $rcfaId === null) ? null : (int) $rcfaId;
        $repId     = ($repId === '' || $repId === null) ? null : (int) $repId;

        $checkedOutFrom = null;
        $checkedOutTo   = null;
        if ($checkedOutDateRange) {
            $dates = explode(' - ', $checkedOutDateRange);
            if (count($dates) === 2) {
                $checkedOutFrom = DateTime::createFromFormat('d/m/Y', trim($dates[0]));
                $checkedOutTo   = DateTime::createFromFormat('d/m/Y', trim($dates[1]));
                if ($checkedOutFrom) {
                    $checkedOutFrom->setTime(0, 0, 0);
                }
                if ($checkedOutTo) {
                    $checkedOutTo->setTime(23, 59, 59);
                }
            }
        }

        $checkedInFrom = null;
        $checkedInTo   = null;
        if ($checkedInDateRange) {
            $dates = explode(' - ', $checkedInDateRange);
            if (count($dates) === 2) {
                $checkedInFrom = DateTime::createFromFormat('d/m/Y', trim($dates[0]));
                $checkedInTo   = DateTime::createFromFormat('d/m/Y', trim($dates[1]));
                if ($checkedInFrom) {
                    $checkedInFrom->setTime(0, 0, 0);
                }
                if ($checkedInTo) {
                    $checkedInTo->setTime(23, 59, 59);
                }
            }
        }

        $signedBookings = $bookingRepository->findSignedAgreements(
            $reference,
            $checkedOutFrom,
            $checkedOutTo,
            $checkedInFrom,
            $checkedInTo
        );

        $items = [];
        foreach ($signedBookings as $booking) {
            $info = $mergedBookingService->getBookingInfo($booking->getReference());
            if (!$info) {
                continue;
            }

            if ($renterId && !$this->matchRenter($info, $renterId)) {
                continue;
            }
            if ($partnerId !== null && !$this->matchPartner($info, $partnerId)) {
                continue;
            }
            if ($rcfaId !== null && !$this->matchRcfa($info, $rcfaId)) {
                continue;
            }
            if ($repId !== null && !$this->matchRep($info, $repId)) {
                continue;
            }
            if ($vehicleNumber !== null && $vehicleNumber !== '' && !$this->matchVehicle($info, $vehicleNumber)) {
                continue;
            }

            $items[] = $info;
        }

        $filters = [
            'reference'           => $reference,
            'renterId'            => $renterId,
            'checkedOutDateRange' => $checkedOutDateRange,
            'checkedInDateRange'   => $checkedInDateRange,
            'partnerId'           => $partnerId,
            'rcfaId'              => $rcfaId,
            'repId'               => $repId,
            'vehicleNumber'       => $vehicleNumber,
        ];

        $renters = $renterRepository->findAll();
        $partners = $partnerRepository->findAll();
        $businessLeads = $businessLeadRepository->findAll();
        $representativeEntities = $representativeProviderResolver->getRepresentatives($this->getUser());
        $representatives = [];
        foreach ($representativeEntities as $rep) {
            $representatives[] = [
                'id'   => $rep->getId(),
                'name' => $rep->getName(),
            ];
        }

        return $this->render('admin/page/agreement/agreement.html.twig', [
            'items'           => $items,
            'filters'         => $filters,
            'renters'         => $renters,
            'partners'        => $partners,
            'businessLeads'   => $businessLeads,
            'representatives' => $representatives,
        ]);
    }

    private function matchRenter(BookingInfo $info, string $renterId): bool
    {
        $renter = $info->getRenter();
        if (!$renter || !method_exists($renter, 'getId')) {
            return false;
        }
        $id = call_user_func([$renter, 'getId']);
        return $id !== null && (string) $id === (string) $renterId;
    }

    private function matchPartner(BookingInfo $info, int $partnerId): bool
    {
        $partner = $info->getPartner();
        return $partner !== null && (int) $partner->getId() === $partnerId;
    }

    private function matchRcfa(BookingInfo $info, int $rcfaId): bool
    {
        $vehicle = $info->getVehicle();
        if ($vehicle === null) {
            return false;
        }
        $bl = $vehicle->getBusinessLead();
        return $bl !== null && (int) $bl->getId() === $rcfaId;
    }

    private function matchRep(BookingInfo $info, int $repId): bool
    {
        $job = $info->getPickupJobAssignment();
        if ($job === null || $job->getAssignedRep() === null) {
            return false;
        }
        return (int) $job->getAssignedRep()->getId() === $repId;
    }

    private function matchVehicle(BookingInfo $info, string $vehicleNumber): bool
    {
        $vehicle = $info->getVehicle();
        if ($vehicle === null || $vehicle->getNumber() === null) {
            return false;
        }
        return stripos($vehicle->getNumber(), $vehicleNumber) !== false;
    }
}
