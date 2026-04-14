<?php

namespace App\Service\Booking;

use App\Entity\Booking\Booking;
use App\Entity\Booking\BookingStatus;
use App\Entity\Booking\ManualBooking;
use App\Legacy\Repository\Booking\BookingRepository as BookingLegacyRepository;
use App\Model\Booking\BookingInfo;
use App\Model\Booking\ManualBookingInfo;
use App\Model\Booking\RegularBookingInfo;
use App\Repository\Booking\BookingStatusRepository;
use App\Repository\Booking\ManualBookingRepository;
use App\Repository\JobAssignmentRepository;
use App\Repository\Vehicle\VehicleOccupationRepository;
use App\Service\Booking\Resolver\BookingInfoResolver;
use App\Service\Booking\Resolver\CommonBookingResolver;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\Security\Core\User\UserInterface;

class MergedBookingService
{
    private $entityManager;
    private $bookingStatusRepository;
    /**
     * @var BookingInfoResolver
     */
    private $bookingInfoResolver;
    /**
     * @var CommonBookingResolver
     */
    private $commonBookingResolver;

    /**
     * Cache mémoire pour éviter de récupérer plusieurs fois les mêmes BookingInfo
     * @var array<string, BookingInfo|null>
     */
    private $bookingInfoCache = [];

    public function __construct(
        EntityManagerInterface      $entityManager,
        BookingStatusRepository     $bookingStatusRepository,
        BookingInfoResolver $bookingInfoProviderResolver,
        CommonBookingResolver $commonBookingResolver,
        JobAssignmentRepository $jobAssignmentRepository
    ) {
        $this->entityManager = $entityManager;
        $this->bookingStatusRepository = $bookingStatusRepository;
        $this->bookingInfoResolver = $bookingInfoProviderResolver;
        $this->commonBookingResolver = $commonBookingResolver;
        $this->jobAssignmentRepository = $jobAssignmentRepository;
    }

    public function getBookingInfo($reference, bool $forceRefetch = false): ?BookingInfo
    {
        if (!$forceRefetch && array_key_exists($reference, $this->bookingInfoCache)) {
            return $this->bookingInfoCache[$reference];
        }

        $bookingInfo = $this->bookingInfoResolver->resolve($reference);

        if (!$bookingInfo) {
            $this->bookingInfoCache[$reference] = null;
            return null;
        }

        $this->commonBookingResolver->fillBookingInfo($bookingInfo);

        $this->bookingInfoCache[$reference] = $bookingInfo;

        return $bookingInfo;
    }

    public function clearBookingInfoCache(?string $reference = null): void
    {
        if ($reference !== null) {
            unset($this->bookingInfoCache[$reference]);
        } else {
            $this->bookingInfoCache = [];
        }
    }

    public function changeStatus($reference, $status)
    {
        $bookingInfo = $this->getBookingInfo($reference);
        $booking = $bookingInfo->getBooking();

        if (!$booking) {
            throw new NotFoundHttpException(sprintf('Booking with reference %s not found', $reference));
        }

        $bookingStatus = $this->bookingStatusRepository->findOneBy(['bookingReference' => $reference]);
        if (!$bookingStatus) {
            if ($booking instanceof ManualBooking && $booking->getBookingStatus() !== null) {
                $bookingStatus = $booking->getBookingStatus();
            } else {
                $bookingStatus = new BookingStatus();
            }
        }

        $bookingStatus->setBookingReference($reference)
            ->setStatus($status)
            ->setBookingType($bookingInfo->getType());

        if ($booking instanceof ManualBooking) {
            $bookingStatus->setManualBooking($booking);
        }

        $this->entityManager->persist($bookingStatus);
        $this->entityManager->flush();
    }


    public static function getStatusColor(string $itemStatus): string
    {
        switch ($itemStatus) {
            case 'Rejected':
            case 'Declined':
            case 'Blocked':
                $bookingStatusColor = 'danger';
                break;
            case 'Canceled':
            case 'Lapsed':
            case 'Cancel out':
            case 'Cancel in':
                $bookingStatusColor = 'warning';
                break;
            case 'Completed':
            case 'Checked out':
            case 'Checked in':
            case 'Closed':
                $bookingStatusColor = 'success';
                break;
            case 'Out':
            case 'In':
            case 'Accepted':
            case 'Vehicle assigned':
            case 'Vehicle unassigned':
                $bookingStatusColor = 'primary';
                break;
            case 'New':
                $bookingStatusColor = 'info';
                break;
            case 'Upcoming':
            default:
                $bookingStatusColor = 'default';
                break;
        }
        return $bookingStatusColor;
    }
    public function getBookingByRep(UserInterface $user): array
    {

        $jobs = $this->jobAssignmentRepository->findBy([
            'assignedRep' => $user
        ]);
        $bookingRefs = [];
        foreach ($jobs as $job) {
            $bookingRefs[] = $job->getBookingRef();
        }
        $choices = array_unique($bookingRefs);
        $bookingFiltereds = array_filter($choices, function($value) {
            return !empty($value) && $value !== null;
        });

        sort($bookingFiltereds);

        $result = !empty($bookingFiltereds) ? array_combine($bookingFiltereds, $bookingFiltereds) : [];


        return $result;
    }
}