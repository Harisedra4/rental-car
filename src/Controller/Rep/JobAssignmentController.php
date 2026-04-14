<?php

namespace App\Controller\Rep;

use App\Constant\BookingStatus;
use App\Model\Booking\BookingInfo;
use App\Repository\JobAssignmentRepository;
use App\DTO\Pagination\Pagination;
use App\Model\Pagination\Criteria as PagerCriteria;
use App\Service\Booking\MergedBookingService;
use App\Service\Booking\MergedBookingsPaginator;
use App\Service\Notification\NotificationChannelResolver;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Exception;

/**
 * @Route("/rep/job-assignments", name="rep_job_assignment_")
 */
class JobAssignmentController extends AbstractController
{
    /**
     * @Route("/list", name="list")
     */
    public function list(
        JobAssignmentRepository $jobAssignmentRepository,
        Request                 $request,
        MergedBookingService    $mergedBookingService
    ): Response {
        $page = (int)($request->get('page', 1));

        $currentUser = $this->getUser();
        if (!$currentUser) {
            return $this->redirectToRoute('admin_login');
        }

        // Build filters from query params
        $reference = trim((string)$request->query->get('reference', ''));
        $schedule = trim((string)$request->query->get('schedule', ''));
        $vehicleNum = trim((string)$request->query->get('vehicleNum', ''));
        $customerName = trim((string)$request->query->get('customerName', ''));
        $actionDateRange = trim((string)$request->query->get('actionDateRange', ''));

        // Parse action date range
        $actionDateFrom = null;
        $actionDateTo = null;
        if ($actionDateRange !== '') {
            $dates = explode(' - ', $actionDateRange);
            if (count($dates) === 2) {
                $actionDateFrom = \DateTime::createFromFormat('d/m/Y', trim($dates[0]));
                $actionDateTo = \DateTime::createFromFormat('d/m/Y', trim($dates[1]));

                if ($actionDateFrom) {
                    $actionDateFrom->setTime(0, 0, 0);
                }
                if ($actionDateTo) {
                    $actionDateTo->setTime(23, 59, 59);
                }
            }
        }

        $criteriaData = [
            'representativeId' => $currentUser->getId(),
        ];
        if ($reference !== '') {
            $criteriaData['reference'] = $reference;
        }
        if ($schedule !== '') {
            $criteriaData['schedule'] = $schedule;
        }

        $criteria = PagerCriteria::fromArray($criteriaData);

        $pagination = $jobAssignmentRepository->paginateBookings(
            $criteria,
            $page,
            Pagination::ITEM_PER_PAGE,
            'rep_job_assignment_list'
        );

        $bookingInfos = [];
        $filteredJabs = [];
        foreach ($pagination->getItems() as $jab) {
            if (!isset($bookingInfos[$jab->getBookingRefWithActionType()])) {
                $info = $mergedBookingService->getBookingInfo($jab->getBookingRef());

                if ($info) {
                    if ($info->getBookingStatus() === BookingStatus::STATUS_CANCELED) {
                        continue;
                    }
                    if ($jab->getTaskType()) {
                        $info->setActionType($jab->getTaskType());
                    }

                    $bookingInfos[$jab->getBookingRefWithActionType()] = $info->{'get' . ucfirst($info->getActionType() . 'Info')}();
                }
            }

            // Post-filter by vehicle number if requested
            if ($vehicleNum !== '') {
                $infoKey = $jab->getBookingRefWithActionType();
                $info = $bookingInfos[$infoKey] ?? null;
                $vehOk = $info && $info->getVehicle() && stripos((string)$info->getVehicle()->getNumber(), $vehicleNum) !== false;
                if (!$vehOk) {
                    continue;
                }
            }

            // Post-filter by customer name if requested
            if ($customerName !== '') {
                $infoKey = $jab->getBookingRefWithActionType();
                $info = $bookingInfos[$infoKey] ?? null;
                $nameHaystack = '';
                if ($info && $info->getRenter()) {
                    $r = $info->getRenter();
                    // Try common fields
                    $parts = [];
                    if (is_callable([$r, 'getFullName'])) { $val = (string)call_user_func([$r, 'getFullName']); if ($val !== '') { $parts[] = $val; } }
                    if (is_callable([$r, 'getLastName'])) { $val = (string)call_user_func([$r, 'getLastName']); if ($val !== '') { $parts[] = $val; } }
                    if (is_callable([$r, 'getFirstName'])) { $val = (string)call_user_func([$r, 'getFirstName']); if ($val !== '') { $parts[] = $val; } }
                    if (is_callable([$r, 'getSurname'])) { $val = (string)call_user_func([$r, 'getSurname']); if ($val !== '') { $parts[] = $val; } }
                    if (is_callable([$r, 'getOtherName'])) { $val = (string)call_user_func([$r, 'getOtherName']); if ($val !== '') { $parts[] = $val; } }
                    $nameHaystack = strtolower(trim(implode(' ', $parts)));
                }
                if ($nameHaystack === '' || stripos($nameHaystack, $customerName) === false) {
                    continue;
                }
            }

            // Post-filter by action date range if requested
            if ($actionDateFrom || $actionDateTo) {
                $infoKey = $jab->getBookingRefWithActionType();
                $info = $bookingInfos[$infoKey] ?? null;
                if ($info && $info->getDate()) {
                    $actionDate = $info->getDate();
                    if ($actionDateFrom && $actionDate < $actionDateFrom) {
                        continue;
                    }
                    if ($actionDateTo && $actionDate > $actionDateTo) {
                        continue;
                    }
                } else {
                    // If no date info, exclude from filtered results
                    continue;
                }
            }

            $filteredJabs[] = $jab;
        }

        // Sort by action date (ascending order - earliest first)
        usort($filteredJabs, function ($a, $b) use ($bookingInfos) {
            $infoA = $bookingInfos[$a->getBookingRefWithActionType()] ?? null;
            $infoB = $bookingInfos[$b->getBookingRefWithActionType()] ?? null;

            $dateA = $infoA && $infoA->getDate() ? $infoA->getDate()->getTimestamp() : 0;
            $dateB = $infoB && $infoB->getDate() ? $infoB->getDate()->getTimestamp() : 0;

            return $dateB <=> $dateA;
        });

        // Rebuild pagination with sorted/filtered items
        $pagination = new Pagination(
            $filteredJabs,
            $page,
            count($filteredJabs),
            Pagination::ITEM_PER_PAGE,
            'rep_job_assignment_list'
        );

        return $this->render('rep/page/job_assignment/list.html.twig', [
            'pagination' => $pagination,
            'bookingInfos' => $bookingInfos,
            'filters' => [
                'reference' => $reference,
                'schedule' => $schedule,
                'vehicleNum' => $vehicleNum,
                'customerName' => $customerName,
                'actionDateRange' => $actionDateRange,
            ],
        ]);
    }

    /**
     * @Route("/send-customer-notification/{channel}/{jobId}", name="send_customer_notification", methods={"GET"})
     */
    public function sendCustomerNotification(
        string $channel,
        string $jobId,
        JobAssignmentRepository $jabRepo,
        MergedBookingService $mergedBookingService,
        NotificationChannelResolver $notificationChannelResolver
    ): RedirectResponse {
        $assignment = $jabRepo->find($jobId);

        if (!$assignment) {
            $this->addFlash('error', 'Aucune attribution trouvée pour ce Job ID.');
            return $this->redirectToRoute('rep_job_assignment_list');
        }

        $currentUser = $this->getUser();
        if (!$currentUser || $assignment->getAssignedRep()->getId() !== $currentUser->getId()) {
            $this->addFlash('error', 'Vous n\'êtes pas autorisé à envoyer cette notification.');
            return $this->redirectToRoute('rep_job_assignment_list');
        }

        $ref = $assignment->getBookingRef();
        $bookingInfo = $mergedBookingService->getBookingInfo($ref);

        if (!$bookingInfo) {
            $this->addFlash('error', 'Réservation non trouvée.');
            return $this->redirectToRoute('rep_job_assignment_list');
        }

        if ($assignment->getTaskType()) {
            $bookingInfo->setActionType($assignment->getTaskType());
        }

        /** @var BookingInfo $booking */
        $booking = $bookingInfo->{'get' . ucfirst($bookingInfo->getActionType() . 'Info')}();

        $renter = $booking->getRenter();
        if (!$renter) {
            $this->addFlash('error', 'Client non trouvé pour cette réservation.');
            return $this->redirectToRoute('rep_job_assignment_list');
        }

        $customerName = $renter->__toString();
        $customerEmail = $renter->getEmail();
        $customerPhone = $renter->getPhone();

        $taskType = strtolower($assignment->getTaskType() ?: $booking->getActionType());
        $notificationType = $taskType === 'pickup' ? 'checkout' : 'checkin';
        $notificationTypeKey = 'customer_' . $notificationType;

        if ($channel === 'email' && empty($customerEmail)) {
            $this->addFlash('error', 'Email du client non disponible.');
            return $this->redirectToRoute('rep_job_assignment_list');
        }

        if ($channel === 'whatsapp' && empty($customerPhone)) {
            $this->addFlash('error', 'Numéro de téléphone du client non disponible.');
            return $this->redirectToRoute('rep_job_assignment_list');
        }

        $context = [
            'booking' => $booking,
            'customerName' => $customerName,
            'customerEmail' => $customerEmail,
            'customerPhone' => $customerPhone,
            'notificationType' => $notificationType,
        ];

        try {
            $notificationChannel = $notificationChannelResolver->resolve($channel, $notificationTypeKey);
            $notificationChannel->send($context);

            $actionLabel = $notificationType === 'checkout' ? 'checkout' : 'check-in';
            $this->addFlash('success', ucfirst($channel) . " notification sent to $customerName for $actionLabel");
        } catch (Exception $e) {
            $this->addFlash('error', $e->getMessage());
        }

        return $this->redirectToRoute('rep_job_assignment_list');
    }
}


