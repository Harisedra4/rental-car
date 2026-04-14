<?php

namespace App\Service\Booking\Resolver;

use App\Entity\Booking\Booking;
use App\Model\Booking\BookingInfo;
use App\Repository\Booking\BookingRepository;
use App\Repository\JobAssignmentRepository;
use App\Service\Booking\CommonBookingProcessorInterface;
use App\Service\Booking\SaveBookingManager;
use Doctrine\ORM\EntityManagerInterface;
use Exception;

class CommonBookingResolver
{
    /** @var CommonBookingProcessorInterface[] */
    private $processors;
    /**
     * @var BookingRepository
     */
    private $bookingRepository;
    /**
     * @var EntityManagerInterface
     */
    private $entityManager;
    /**
     * @var JobAssignmentRepository
     */
    private $jobAssignmentRepository;

    public function __construct(
        iterable $processors,
        BookingRepository $bookingRepository,
        EntityManagerInterface $entityManager,
        JobAssignmentRepository $jobAssignmentRepository
    ) {
        $this->processors = $processors;
        $this->bookingRepository = $bookingRepository;
        $this->entityManager = $entityManager;
        $this->jobAssignmentRepository = $jobAssignmentRepository;
    }

    public function fillBookingInfo(BookingInfo $bookingInfo): Booking
    {
        $reference = $bookingInfo->getReference();
        $commonBooking = $this->bookingRepository->findOrCreateByReference($reference);

        // Load JobAssignment for this booking
        $jobAssignment = $this->jobAssignmentRepository->findOneBy(['bookingRef' => $reference, 'taskType' => BookingInfo::ACTION_TYPE_PICKUP]);
        if ($jobAssignment) {
            $bookingInfo->setPickupJobAssignment($jobAssignment);
        }

        $jobAssignment = $this->jobAssignmentRepository->findOneBy(['bookingRef' => $reference, 'taskType' => BookingInfo::ACTION_TYPE_RETURN]);
        if ($jobAssignment) {
            $bookingInfo->setReturnJobAssignment($jobAssignment);
        }

        if ($commonBooking->getId()){
            $bookingInfo->setCommonBooking($commonBooking);
            return $commonBooking;
        }

        $driver = SaveBookingManager::createDriverFromRenter($bookingInfo->getRenter());
        $commonBooking->addDriver($driver);
        $bookingInfo->setCommonBooking($commonBooking);

        foreach ($this->processors as $processor) {
            if ($processor->supports($bookingInfo)) {
                $processor->fillCommonBooking($commonBooking);
            }
        }

        $this->entityManager->persist($driver);
        $this->entityManager->persist($commonBooking);
        $this->entityManager->flush();

        return $commonBooking;
    }
}