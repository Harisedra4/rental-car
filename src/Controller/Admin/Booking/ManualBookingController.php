<?php

namespace App\Controller\Admin\Booking;

use App\DTO\Pagination\Pagination;
use App\Entity\Booking\ManualBooking;
use App\Entity\Booking\Renter;
use App\Form\Booking\ManualBookingFormType;
use App\Model\Pagination\Criteria;
use App\Repository\Booking\ManualBookingRepository;
use App\Repository\Vehicle\VehicleOccupationRepository;
use App\Repository\Vehicle\VehicleRepository;
use App\Service\Booking\ManualBookingImportService;
use App\Service\Booking\MergedBookingService;
use App\Service\Search\DateRangeSearchCriteriaBuilder;
use App\Service\Vehicle\VehicleAssignmentContext;
use App\Wp\Entity\IdriveCarRentalItems;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\NonUniqueResultException;
use Doctrine\ORM\NoResultException;
use Doctrine\Persistence\ManagerRegistry;
use Exception;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\Routing\Annotation\Route;

/**
 * @Route("/booking/manual", name="admin_manual_booking_")
 */
class ManualBookingController extends AbstractController
{

    /**
     * @var ManualBookingRepository
     */
    private $repository;

    /**
     * @var EntityManagerInterface
     */
    private $entityManager;

    /**
     * @var ManualBookingImportService
     */
    private $importService;
    /**
     * @var VehicleOccupationRepository
     */
    private $vehicleOccupationRepository;


    public function __construct(
        ManualBookingRepository    $repository,
        EntityManagerInterface     $entityManager,
        ManualBookingImportService $importService, 
        VehicleOccupationRepository $vehicleOccupationRepository
    )
    {
        $this->repository = $repository;
        $this->entityManager = $entityManager;
        $this->importService = $importService;
        $this->vehicleOccupationRepository = $vehicleOccupationRepository;
    }

    /**
     * @Route("/list/{page<\d+>?1}", name="list")
     *
     * @param $page
     *
     * @param Request $request
     * @param DateRangeSearchCriteriaBuilder $dateRangeBuilder
     * @return Response
     * @throws NoResultException
     * @throws NonUniqueResultException
     */
    public function indexAction($page, Request $request, DateRangeSearchCriteriaBuilder $dateRangeBuilder): Response
    {
        $pickupDateInput = $request->get('pickup-date');
        $returnDateInput = $request->get('return-date');
        $bookedDateInput = $request->get('booked-date');
        $reference = $request->get('reference');
        $renter = $request->get('filter-renter');

        // Build criteria array with basic filters
        $criteriaArray = [
            'reference' => $reference ? \App\Utils\CriteriaBuilder::referenceLike($reference) : null,
            'renter' => $renter,
        ];

        // Add date range criteria using the service
        $criteriaArray = $dateRangeBuilder->addMultipleDateRangeCriteria($criteriaArray, [
            'pickupDate' => $pickupDateInput,
            'returnDate' => $returnDateInput,
            'bookedDate' => $bookedDateInput,
        ]);

        $criteria = Criteria::fromArray($criteriaArray);

        $paginatedCollection = $this->repository->paginateCollection(
            $criteria,
            $page,
            Pagination::ITEM_PER_PAGE,
            'admin_vehicle_list'
        );

        /**
         * Find renters
         */
        $renters = $this->entityManager->getRepository(Renter::class)->findBy([], ['surname' => 'ASC']);

        return $this->render('admin/page/bookings/manual/list.html.twig', [
            'pagination' => $paginatedCollection,
            'renters' => $renters,
            'filters' => [
                'pickupDate' => $pickupDateInput,
                'returnDate' => $returnDateInput,
                'bookedDate' => $bookedDateInput,
                'reference' => $reference,
                'renterId' => $renter
            ]
        ]);
    }

    /**
     * @Route("/import", name="import", methods={"GET", "POST"})
     *
     * @param Request $request
     * @return Response
     */
    public function importAction(Request $request, ManagerRegistry $registry): Response
    {
        if ($request->isMethod('POST')) {
            $uploadedFile = $request->files->get('csv_file');

            $validation = $this->importService->validateCsvFile($uploadedFile);
            if (!$validation['valid']) {
                foreach ($validation['errors'] as $error) {
                    $this->addFlash('error', $error);
                }
                return $this->redirectToRoute('admin_manual_booking_import');
            }

            try {
                $result = $this->importService->importFromCsv($uploadedFile);

                if ($result['success'] > 0) {
                    $this->addFlash('success', sprintf('%d bookings have been imported successfully', $result['success']));
                }

                if (!empty($result['errors'])) {
                    foreach ($result['errors'] as $error) {
                        $this->addFlash('error', $error);
                    }
                }
            } catch (Exception $e) {
                $this->addFlash('error', 'Import error: ' . $e->getMessage());
            }

            return $this->redirectToRoute('admin_manual_booking_import');
        }

        $wpEntityManager = $registry->getManager('wp');
        $vehicleTypes = $wpEntityManager->getRepository(IdriveCarRentalItems::class)
            ->createQueryBuilder('v')
            ->leftJoin('v.manufacturer', 'm')
            ->select('v.itemId, v.modelName, m.manufacturerTitle')
            ->where('v.enabled = :enabled')
            ->setParameter('enabled', true)
            ->orderBy('m.manufacturerTitle', 'ASC')
            ->addOrderBy('v.modelName', 'ASC')
            ->getQuery()
            ->getResult();

        return $this->render('admin/page/bookings/manual/import.html.twig', [
            'vehicleTypes' => $vehicleTypes
        ]);
    }

    /**
     * @Route("/download-template", name="download_template")
     *
     * @return Response
     */
    public function downloadTemplateAction(): Response
    {
        $csvContent = $this->importService->generateTemplateContent();

        $response = new Response($csvContent);
        $response->headers->set('Content-Type', 'text/csv');
        $response->headers->set('Content-Disposition', 'attachment; filename="offline_booking_template.csv"');

        return $response;
    }

    /**
     * @Route("/{bookingRef}/view", name="view")
     *
     * @param $bookingRef
     * @return Response
     */
    public function viewAction($bookingRef): Response
    {
        $manualBooking = $this->repository->findOneBy(['reference' => $bookingRef]);

        if (!$manualBooking instanceof ManualBooking) {
            throw new NotFoundHttpException(sprintf('Manual booking with reference %s not found', $bookingRef));
        }

        return $this->render('admin/page/bookings/manual/view.html.twig', [
            'booking' => $manualBooking
        ]);
    }

    /**
     * @Route("/new", name="new")
     * @Route("/{bookingRef}/edit", name="edit")
     *
     * @return Response
     */
    public function createAction(Request $request, ?string $bookingRef, VehicleAssignmentContext $assignmentContext): Response
    {
        $entity = $this->repository->findOneBy(['reference' => $bookingRef]) ?? new ManualBooking();
        $form = $this->createForm(ManualBookingFormType::class, $entity);

        $vehicleOccupation = $this->vehicleOccupationRepository->findOneBy(['bookingReference' => $bookingRef]);

        $isCarAlreadyAssigned = $vehicleOccupation && $vehicleOccupation->getVehicle();

        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // Capture user choice for date changes from modal
            $userChoice = $request->request->get('user_date_change_choice', 'unassign');
            $changeType = $request->request->get('date_change_type', 'return');
            $hasPastOverlap = $request->request->get('has_past_overlap', '0') === '1';

            // Store in context for subscriber to access
            if ($bookingRef) {
                $assignmentContext->setUserChoice($userChoice, $bookingRef);
                $assignmentContext->setChangeType($changeType, $bookingRef);
                $assignmentContext->setHasPastOverlap($hasPastOverlap, $bookingRef);
            }

            $this->entityManager->persist($entity);
            $this->entityManager->flush();

            // Clean up context
            $assignmentContext->clear();

            $this->addFlash('success', 'Booking saved successfully');

            return $this->redirectToRoute('admin_planning_list');
        }

        return $this->render('admin/page/bookings/manual/form.html.twig', [
            'form' => $form->createView(),
            'isCarAlreadyAssigned' => $isCarAlreadyAssigned,
            'booking' => $entity,
            'vehicleOccupation' => $vehicleOccupation,
        ]);
    }

    /**
     * @Route("/check-past-reservations", name="check_past_reservations", methods={"GET"})
     *
     * @param Request $request
     * @param MergedBookingService $mergedBookingService
     * @param VehicleRepository $vehicleRepository
     * @return JsonResponse
     */
    public function checkPastReservationsAction(
        Request $request,
        MergedBookingService $mergedBookingService,
        VehicleRepository $vehicleRepository
    ): JsonResponse
    {
        $vehicleId = $request->query->get('vehicleId');
        $bookingReference = $request->query->get('bookingReference');
        $newStartDate = $request->query->get('newStartDate');
        $newEndDate = $request->query->get('newEndDate');

        if (!$vehicleId || !$bookingReference || !$newStartDate || !$newEndDate) {
            return new JsonResponse(['error' => 'Missing required parameters'], 400);
        }

        $vehicle = $vehicleRepository->find($vehicleId);
        if (!$vehicle) {
            return new JsonResponse(['error' => 'Vehicle not found'], 404);
        }

        // Parse dates
        $newStart = \DateTime::createFromFormat('Y-m-d H:i:s', $newStartDate);
        $newEnd = \DateTime::createFromFormat('Y-m-d H:i:s', $newEndDate);

        if (!$newStart || !$newEnd) {
            return new JsonResponse(['error' => 'Invalid date format'], 400);
        }

        // Get current booking occupation
        $currentOccupation = $this->vehicleOccupationRepository->findOneBy([
            'bookingReference' => $bookingReference
        ]);

        if (!$currentOccupation) {
            return new JsonResponse([
                'hasPastReservations' => false,
                'hasOverlapWithPast' => false,
                'affectedPastBookings' => [],
                'hasFutureReservations' => false,
                'affectedFutureBookings' => []
            ]);
        }

        // Get all occupations for this vehicle
        $allOccupations = $this->vehicleOccupationRepository->findBy(['vehicle' => $vehicle]);

        $currentOriginalStart = $currentOccupation->getStartDate();
        $currentOriginalEnd = $currentOccupation->getEndDate();

        $pastOccupations = [];
        $futureOccupations = [];

        foreach ($allOccupations as $occupation) {
            // Skip current booking
            if ($occupation->getBookingReference() === $bookingReference) {
                continue;
            }

            // Past occupations: end before current booking's original start date
            if ($occupation->getEndDate() <= $currentOriginalStart) {
                $pastOccupations[] = $occupation;
            }

            // Future occupations: start after or at current booking's original end date
            if ($occupation->getStartDate() >= $currentOriginalEnd) {
                $futureOccupations[] = $occupation;
            }
        }

        // Check for overlaps with PAST occupations
        $hasPastReservations = count($pastOccupations) > 0;
        $hasOverlapWithPast = false;
        $affectedPastBookings = [];

        foreach ($pastOccupations as $occupation) {
            $occStart = $occupation->getStartDate();
            $occEnd = $occupation->getEndDate();

            // Check if new START date overlaps with past occupation
            if ($newStart < $occEnd && $newEnd > $occStart) {
                $hasOverlapWithPast = true;

                // Get booking info
                $pastBooking = $mergedBookingService->getBookingInfo($occupation->getBookingReference());
                if ($pastBooking) {
                    $affectedPastBookings[] = [
                        'reference' => $occupation->getBookingReference(),
                        'customerName' => $pastBooking->getRenter() ? $pastBooking->getRenter()->getFullName() : 'N/A',
                        'period' => $occStart->format('d/m/Y H:i') . ' - ' . $occEnd->format('d/m/Y H:i'),
                    ];
                }
            }
        }

        // Check future reservations (for the optional radio buttons)
        $hasFutureReservations = count($futureOccupations) > 0;
        $affectedFutureBookings = [];

        foreach ($futureOccupations as $occupation) {
            $occStart = $occupation->getStartDate();
            $occEnd = $occupation->getEndDate();

            $futureBooking = $mergedBookingService->getBookingInfo($occupation->getBookingReference());
            if ($futureBooking) {
                $affectedFutureBookings[] = [
                    'reference' => $occupation->getBookingReference(),
                    'customerName' => $futureBooking->getRenter() ? $futureBooking->getRenter()->getFullName() : 'N/A',
                    'period' => $occStart->format('d/m/Y H:i') . ' - ' . $occEnd->format('d/m/Y H:i'),
                ];
            }
        }

        return new JsonResponse([
            'hasPastReservations' => $hasPastReservations,
            'hasOverlapWithPast' => $hasOverlapWithPast,
            'affectedPastBookings' => $affectedPastBookings,
            'hasFutureReservations' => $hasFutureReservations,
            'affectedFutureBookings' => $affectedFutureBookings
        ]);
    }

    /**
     * @Route("/check-future-reservations", name="check_future_reservations", methods={"GET"})
     *
     * @param Request $request
     * @param MergedBookingService $mergedBookingService
     * @param VehicleRepository $vehicleRepository
     * @return JsonResponse
     */
    public function checkFutureReservationsAction(
        Request $request,
        MergedBookingService $mergedBookingService,
        VehicleRepository $vehicleRepository
    ): JsonResponse
    {
        $vehicleId = $request->query->get('vehicleId');
        $bookingReference = $request->query->get('bookingReference');
        $newStartDate = $request->query->get('newStartDate');
        $newEndDate = $request->query->get('newEndDate');
        $isCheckedOut = $request->query->get('isCheckedOut', 'false') === 'true';

        if (!$vehicleId || !$bookingReference || !$newStartDate || !$newEndDate) {
            return new JsonResponse(['error' => 'Missing required parameters'], 400);
        }

        $vehicle = $vehicleRepository->find($vehicleId);
        if (!$vehicle) {
            return new JsonResponse(['error' => 'Vehicle not found'], 404);
        }

        // Parse dates
        $newStart = \DateTime::createFromFormat('Y-m-d H:i:s', $newStartDate);
        $newEnd = \DateTime::createFromFormat('Y-m-d H:i:s', $newEndDate);

        if (!$newStart || !$newEnd) {
            return new JsonResponse(['error' => 'Invalid date format'], 400);
        }

        // Get current booking occupation
        $currentOccupation = $this->vehicleOccupationRepository->findOneBy([
            'bookingReference' => $bookingReference
        ]);

        if (!$currentOccupation) {
            return new JsonResponse([
                'hasFutureReservations' => false,
                'hasOverlap' => false,
                'affectedBookings' => []
            ]);
        }

        // Get all future occupations for this vehicle (after current booking's original end date)
        $allOccupations = $this->vehicleOccupationRepository->findBy(['vehicle' => $vehicle]);

        $currentOriginalEnd = $currentOccupation->getEndDate();
        $futureOccupations = [];

        foreach ($allOccupations as $occupation) {
            // Skip current booking
            if ($occupation->getBookingReference() === $bookingReference) {
                continue;
            }

            // Only consider occupations that start after or at the current booking's original end date
            if ($occupation->getStartDate() >= $currentOriginalEnd) {
                $futureOccupations[] = $occupation;
            }
        }

        $hasFutureReservations = count($futureOccupations) > 0;
        $hasOverlap = false;
        $affectedBookings = [];

        // Check for overlaps with the NEW dates
        foreach ($futureOccupations as $occupation) {
            $occStart = $occupation->getStartDate();
            $occEnd = $occupation->getEndDate();

            // Check if new dates overlap with future occupation
            if ($newStart < $occEnd && $newEnd > $occStart) {
                $hasOverlap = true;

                // Get booking info
                $futureBooking = $mergedBookingService->getBookingInfo($occupation->getBookingReference());
                if ($futureBooking) {
                    $affectedBookings[] = [
                        'reference' => $occupation->getBookingReference(),
                        'customerName' => $futureBooking->getRenter() ? $futureBooking->getRenter()->getFullName() : 'N/A',
                        'period' => $occStart->format('d/m/Y H:i') . ' - ' . $occEnd->format('d/m/Y H:i'),
                    ];
                }
            }
        }

        return new JsonResponse([
            'hasFutureReservations' => $hasFutureReservations,
            'hasOverlap' => $hasOverlap,
            'affectedBookings' => $affectedBookings
        ]);
    }
}
