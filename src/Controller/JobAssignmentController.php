<?php

namespace App\Controller;

use App\Constant\BookingStatus;
use App\DTO\Pagination\Pagination;
use App\Entity\JobAssignment;
use App\Entity\User\User;
use App\Entity\Vehicle\BusinessLead;
use App\Model\Pagination\Criteria as PagerCriteria;
use App\Repository\JobAssignmentRepository;
use App\Repository\UserRepository;
use App\Security\Voter\JobAssignmentVoter;
use App\Service\Booking\MergedBookingService;
use App\Service\Notification\NotificationChannelResolver;
use App\Service\Pdf\PdfGeneratorService;
use App\Service\Representative\RepresentativeProviderResolver;
use DateTime;
use Doctrine\ORM\EntityManagerInterface;
use Exception;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Bridge\Twig\Mime\TemplatedEmail;
use App\Service\WhatsApp\WhatsAppService;

/**
 * @Route("/job-assignments", name="job_assignment_")
 */
class JobAssignmentController extends AbstractController
{
    /**
     * @var MergedBookingService
     */
    private $mergedBookingService;

    /**
     * @var NotificationChannelResolver
     */
    private $notificationChannelResolver;

    /**
     * @var PdfGeneratorService
     */
    private $pdfGeneratorService;

    /**
     * @var RepresentativeProviderResolver
     */
    private $representativeProviderResolver;

    /**
     * @var MailerInterface
     */
    private $mailer;

    /**
     * @var WhatsAppService
     */
    private $whatsAppService;

    /**
     * @var string
     */
    private $fromAddress;

    public function __construct(
        MergedBookingService $mergedBookingService,
        NotificationChannelResolver $notificationChannelResolver,
        PdfGeneratorService $pdfGeneratorService,
        RepresentativeProviderResolver $representativeProviderResolver,
        MailerInterface $mailer,
        WhatsAppService $whatsAppService,
        string $fromAddress
    ) {
        $this->mergedBookingService = $mergedBookingService;
        $this->notificationChannelResolver = $notificationChannelResolver;
        $this->pdfGeneratorService = $pdfGeneratorService;
        $this->representativeProviderResolver = $representativeProviderResolver;
        $this->mailer = $mailer;
        $this->whatsAppService = $whatsAppService;
        $this->fromAddress = $fromAddress;
    }

    /**
     * @Route("/create", name="create", methods={"POST"})
     */
    public function create(
        Request $request,
        UserRepository $userRepository,
        EntityManagerInterface $entityManager,
        JobAssignmentRepository $jabRepository
    ): RedirectResponse
    {
        $jab = new JobAssignment();
        $this->denyAccessUnlessGranted(JobAssignmentVoter::CREATE, $jab);

        $data = json_decode($request->getContent(), true);

        if ($data === null) {
            $representativeId = $request->request->get('representativeId');
            $assignments = [];
            $references = $request->request->get('references', []);
            $actionTypes = $request->request->get('actionTypes', []);

            foreach ($references as $ref) {
                if (!isset($assignments[$ref])) {
                    $assignments[$ref] = [];
                }
                $assignments[$ref][] = $actionTypes[$ref] ?? null;
            }

            $filters = $request->request->get('filters', []);
        } else {
            $representativeId = $data['representativeId'] ?? null;
            $assignments = $data['assignments'] ?? [];
            $filters = $data['filters'] ?? [];
        }

        if (empty($assignments)) {
            throw $this->createNotFoundException('Aucune réservation sélectionnée.');
        }
        if (!$representativeId) {
            throw $this->createNotFoundException('Aucun représentant sélectionné.');
        }

        $representative = $userRepository->find($representativeId);
        if (!$representative) {
            throw $this->createNotFoundException('Représentant non trouvé.');
        }

        // Generate unique action ID for this batch of assignments
        $date = (new DateTime())->format('Ym');
        $lastAssignment = $jabRepository->findLastActionIdByDate($date);

        $counter = 1;
        if ($lastAssignment && $lastAssignment->getActionId()) {
            if (preg_match('/job_\d{6}(\d{4})/', $lastAssignment->getActionId(), $matches)) {
                $counter = (int)$matches[1] + 1;
            }
        }

        $actionId = sprintf('job_%s%04d', $date, $counter);

        $createdAssignments = [];
        $bookings = [];

        // Loop through assignments: { "REF1": ["Pickup", "Return"], "REF2": ["Pickup"] }
        foreach ($assignments as $ref => $actionTypes) {
            $bookingInfo = $this->mergedBookingService->getBookingInfo($ref);
            if (!$bookingInfo) {
                continue;
            }

            // Create an assignment for each action type
            foreach ($actionTypes as $taskType) {
                if (empty($taskType)) {
                    continue;
                }

                // Check if booking is already assigned for this specific task type
                $existingAssignment = $jabRepository->findOneBy(['bookingRef' => $ref, 'taskType' => $taskType]);
                if ($existingAssignment) {
                    $entityManager->remove($existingAssignment);
                    $entityManager->flush();
                }

                $jab = new JobAssignment();
                $jab->setBookingRef($ref);
                $jab->setTaskType($taskType);
                $jab->setAssignedRep($representative);
                $jab->setAssignmentDate(new DateTime());
                $jab->setActionId($actionId);

                $entityManager->persist($jab);
                $createdAssignments[] = $jab;

                // Collect booking info for notification
                if (!isset($bookings[$ref])) {
                    $bookingInfoCopy = clone $bookingInfo;
                    if ($taskType) {
                        $bookingInfoCopy->setActionType($taskType);
                    }
                    $bookings[$ref] = $bookingInfoCopy;
                }
            }
        }

        $entityManager->flush();

        // Automatically send email and WhatsApp to representative after assignment/re-assignment
        // Only when action is triggered by Super Admin or RCFA
        if (($this->isGranted('ROLE_SUPER_ADMIN') || $this->isGranted('ROLE_RCFA'))
            && !empty($createdAssignments) && !empty($bookings)
        ) {
            try {
                $assignmentDate = (new DateTime())->format('d/m/Y H:i');

                $context = [
                    'representative' => $representative,
                    'assignmentDate' => $assignmentDate,
                    'bookings' => array_values($bookings),
                    'assignments' => $createdAssignments,
                ];

                // Email auto
                if ($representative->getEmail()) {
                    try {
                        $emailChannel = $this->notificationChannelResolver->resolve('email', 'job_assignment');
                        $emailChannel->send($context);
                    } catch (Exception $e) {
                        $this->addFlash('error', 'Unable to send email notification to representative: ' . $e->getMessage());
                    }
                }

                // WhatsApp auto
                if ($representative->getPhone()) {
                    try {
                        $whatsAppChannel = $this->notificationChannelResolver->resolve('whatsapp', 'job_assignment');
                        $whatsAppChannel->send($context);
                    } catch (Exception $e) {
                        $this->addFlash('error', 'Unable to send WhatsApp notification to representative: ' . $e->getMessage());
                    }
                }
            } catch (Exception $e) {
                $this->addFlash('error', 'Unable to send notification to representative: ' . $e->getMessage());
            }
        }

        $this->addFlash('success', sprintf('Assignation créée avec succès (ID: %s)', $actionId));

        $redirectRoute = $this->determineRedirectRoute();
        return $this->redirectToRoute($redirectRoute, $filters);
    }

    /**
     * @Route("/list", name="list")
     */
    public function list(JobAssignmentRepository $jabRepo, Request $request, UserRepository $userRepository): Response
    {
        $page = (int)($request->get('page', 1));
        $representativeId = $request->get('representativeId');
        $reference = $request->get('reference');
        $customerName = $request->get('customerName');
        $vehicleNum = $request->get('vehicleNum');
        $schedule = $request->get('schedule');
        $assignmentDateRange = $request->get('assignmentDateRange');

        $assignmentDateFrom = null;
        $assignmentDateTo = null;
        if (!empty($assignmentDateRange)) {
            $dates = explode(' - ', $assignmentDateRange);
            if (count($dates) === 2) {
                $assignmentDateFrom = DateTime::createFromFormat('d/m/Y', trim($dates[0]));
                $assignmentDateTo = DateTime::createFromFormat('d/m/Y', trim($dates[1]));

                if ($assignmentDateFrom) {
                    $assignmentDateFrom->setTime(0, 0, 0);
                }
                if ($assignmentDateTo) {
                    $assignmentDateTo->setTime(23, 59, 59);
                }
            }
        }

        $references = [];
        if (!empty($customerName)) {
        }

        $criteria = PagerCriteria::fromArray([
            'representativeId' => $representativeId,
            'reference' => $reference,
            'references' => $references,
            'vehicleNum' => $vehicleNum,
            'schedule' => $schedule,
            'assignmentDateFrom' => $assignmentDateFrom,
            'assignmentDateTo' => $assignmentDateTo,
        ]);

        $pagination = $jabRepo->paginateBookings($criteria, $page, Pagination::ITEM_PER_PAGE, 'job_assignment_list');

        $currentUser = $this->getUser();
        $representatives = $this->representativeProviderResolver->getRepresentatives($currentUser);

        $bookingInfos = [];
        $filteredJabs = [];

        foreach ($pagination->getItems() as $jab) {
            $jabRefByType = $jab->getBookingRefWithActionType();
            if (!isset($bookingInfos[$jabRefByType])) {
                $info = $this->mergedBookingService->getBookingInfo($jab->getBookingRef());

                if ($info) {
                    if ($info->getBookingStatus() === BookingStatus::STATUS_CANCELED) {
                        continue;
                    }
                    if ($jab->getTaskType()) {
                        $info->setActionType($jab->getTaskType());
                    }
                    $bookingInfos[$jabRefByType] = $info->{'get' . ucfirst($info->getActionType() . 'Info')}();
                }
            }

            if (!empty($vehicleNum)) {
                $info = $bookingInfos[$jabRefByType] ?? null;
                if (!$info || !$info->getVehicle() || !str_contains(strtolower($info->getVehicle()->getNumber()), strtolower($vehicleNum))) {
                    continue;
                }
            }

            $filteredJabs[] = $jab;
        }

        usort($filteredJabs, function(JobAssignment $a,JobAssignment $b) use ($bookingInfos) {
            $infoA = $bookingInfos[$a->getBookingRefWithActionType()] ?? null;
            $infoB = $bookingInfos[$b->getBookingRefWithActionType()] ?? null;

            $dateA = $infoA && $infoA->getDate() ? $infoA->getDate() : null;
            $dateB = $infoB && $infoB->getDate() ? $infoB->getDate() : null;

            if ($dateA === null && $dateB === null) return 0;
            if ($dateA === null) return 1;
            if ($dateB === null) return -1;

            return $dateB <=> $dateA;
        });

        $pagination = new Pagination(
            $filteredJabs,
            $page,
            count($filteredJabs),
            Pagination::ITEM_PER_PAGE,
            'job_assignment_list'
        );

        $template = $this->determineListTemplate();

        return $this->render($template, [
            'pagination' => $pagination,
            'bookingInfos' => $bookingInfos,
            'representatives' => $representatives,
            'assignments' => $pagination->getItems(),
            'filters' => [
                'representativeId' => $representativeId,
                'reference' => $reference,
                'customerName' => $customerName,
                'vehicleNum' => $vehicleNum,
                'schedule' => $schedule,
                'assignmentDateRange' => $assignmentDateRange,
            ]
        ]);
    }

    /**
     * @Route("/pdf", name="pdf", methods={"GET"})
     */
    public function pdf(Request $request, JobAssignmentRepository $jabRepo): Response
    {
        $this->denyAccessUnlessGranted(JobAssignmentVoter::GENERATE_PDF);

        $actionId = $request->get('actionId');
        $references = $request->get('references');

        if ($actionId) {
            $assignments = $jabRepo->findBy(['actionId' => $actionId]);
        } elseif ($references) {
            $references = explode(',', $references);
            $assignments = $jabRepo->findBy(['bookingRef' => $references]);
        } else {
            throw $this->createNotFoundException('Aucun actionId ou référence de réservation fournie.');
        }

        if (empty($assignments)) {
            throw $this->createNotFoundException('Aucune attribution trouvée.');
        }

        $firstAssignment = $assignments[0];
        $representative = $firstAssignment->getAssignedRep();
        $assignmentDate = $firstAssignment->getAssignmentDate()->format('d/m/Y H:i');

        $bookings = [];
        foreach ($assignments as $jab) {
            $ref = $jab->getBookingRef();
            $bookingInfo = $this->mergedBookingService->getBookingInfo($ref);
            if ($bookingInfo) {
                if ($jab->getTaskType()) {
                    $bookingInfo->setActionType($jab->getTaskType());
                }
                $bookings[] = $bookingInfo;
            }
        }

        $fileName = sprintf('job_assign_%s_%s.pdf', $representative->getId(), (new DateTime())->format('Ymd_His'));

        return $this->pdfGeneratorService->generateFromTemplate(
            'admin/page/bookings/planning/job_assign_pdf.html.twig',
            [
                'bookings' => $bookings,
                'assignmentDate' => $assignmentDate,
                'representative' => $representative,
                'assignments' => $assignments,
            ],
            $fileName
        );
    }

    /**
     * @Route("/send-notification/{channel}", name="send_notification", methods={"GET"})
     */
    public function sendNotification(string $channel, Request $request, JobAssignmentRepository $jabRepo): Response
    {
        $jobId = $request->get('jobId');

        if (!$jobId) {
            $this->addFlash('error', 'Job ID manquant.');
            $redirectRoute = $this->determineRedirectRoute();
            return $this->redirectToRoute($redirectRoute);
        }

        $assignment = $jabRepo->find($jobId);

        if (!$assignment) {
            $this->addFlash('error', 'Aucune attribution trouvée pour ce Job ID.');
            $redirectRoute = $this->determineRedirectRoute();
            return $this->redirectToRoute($redirectRoute);
        }

        $this->denyAccessUnlessGranted('JOB_ASSIGNMENT_SEND_NOTIFICATION', $assignment);

        $representative = $assignment->getAssignedRep();
        $assignmentDate = $assignment->getAssignmentDate()->format('d/m/Y H:i');
        $repName = $representative->getName();

        $ref = $assignment->getBookingRef();
        $bookingInfo = $this->mergedBookingService->getBookingInfo($ref);

        $bookings = [];
        if ($bookingInfo) {
            if ($assignment->getTaskType()) {
                $bookingInfo->setActionType($assignment->getTaskType());
            }
            $bookings[] = $bookingInfo;
        }

        $context = [
            'representative' => $representative,
            'assignmentDate' => $assignmentDate,
            'bookings' => $bookings,
            'assignments' => [$assignment],
        ];

        try {
            $notificationChannel = $this->notificationChannelResolver->resolve($channel, 'job_assignment');
            $notificationChannel->send($context);

            $this->addFlash('success', ucfirst($channel) . " notification sent to $repName");
        } catch (Exception $e) {
            $this->addFlash('error', $e->getMessage());
        }

        $redirectRoute = $this->determineRedirectRoute();
        return $this->redirectToRoute($redirectRoute);
    }

    /**
     * @Route("/unassign/{jobAssignmment}", name="unassign", methods={"GET"})
     */
    public function unassign(JobAssignment $jobAssignmment, EntityManagerInterface $entityManager): RedirectResponse
    {
        if (!$jobAssignmment) {
            $this->addFlash('error', 'No assignment found.');
            $redirectRoute = $this->determineRedirectRoute();
            return $this->redirectToRoute($redirectRoute);
        }

        $this->denyAccessUnlessGranted(JobAssignmentVoter::DELETE, $jobAssignmment);

        // Notify representative on unassign only for Super Admin or RCFA
        if ($this->isGranted('ROLE_SUPER_ADMIN') || $this->isGranted('ROLE_RCFA')) {
            $this->notifyRepresentativeOnUnassign($jobAssignmment);
        }

        $entityManager->remove($jobAssignmment);
        $entityManager->flush();

        $this->addFlash('success', sprintf('Assignment %s has been successfully unassigned.', $jobAssignmment->getActionId()));

        $redirectRoute = $this->determineRedirectRoute();
        return $this->redirectToRoute($redirectRoute);
    }

    /**
     * Notify representative (email + WhatsApp) that a job assignment has been unassigned.
     */
    private function notifyRepresentativeOnUnassign(JobAssignment $jobAssignmment): void
    {
        try {
            $rep = $jobAssignmment->getAssignedRep();
            if (!$rep) {
                return;
            }

            $repName = $rep->getName();
            $repEmail = $rep->getEmail();
            $repPhone = $rep->getPhone();

            $bookingRef = $jobAssignmment->getBookingRef();
            $taskType = $jobAssignmment->getTaskType() ?: 'task';
            $assignmentId = $jobAssignmment->getActionId();

            // Email notification with existing HTML design/theme, updated content
            if ($repEmail) {
                try {
                    $email = (new TemplatedEmail())
                        ->from($this->fromAddress)
                        ->to($repEmail)
                        ->subject('Job Unassignment Notification')
                        ->htmlTemplate('admin/page/bookings/planning/job_unassignment_notification.html.twig')
                        ->context([
                            'repName' => $repName,
                            'assignmentId' => $assignmentId,
                            'bookingRef' => $bookingRef,
                            'taskType' => ucfirst($taskType),
                        ]);

                    $this->mailer->send($email);
                } catch (Exception $e) {
                    $this->addFlash('error', 'Unable to send unassignment email to representative: ' . $e->getMessage());
                }
            }

            // WhatsApp notification aligned with email content
            if ($repPhone) {
                try {
                    $message = sprintf(
                        "Dear %s,\n\nThe following task has been unassigned from you:\n\n" .
                        "Assignment ID: %s\n" .
                        "Booking reference: %s\n" .
                        "Task type: %s\n\n" .
                        "If you have any questions, please contact the office.\n\n" .
                        "IDRIVE Mauritius",
                        $repName,
                        $assignmentId,
                        $bookingRef,
                        ucfirst($taskType)
                    );

                    $this->whatsAppService->sendMessage($repPhone, $message);
                } catch (Exception $e) {
                    $this->addFlash('error', 'Unable to send unassignment WhatsApp to representative: ' . $e->getMessage());
                }
            }
        } catch (Exception $e) {
            $this->addFlash('error', 'Unable to notify representative about unassignment: ' . $e->getMessage());
        }
    }

    /**
     * @Route("/batch-pdf", name="batch_pdf", methods={"GET"})
     */
    public function batchPdf(Request $request, JobAssignmentRepository $jabRepo): Response
    {


        $jobIds = $request->get('jobIds');

        if (!$jobIds) {
            throw $this->createNotFoundException('No job IDs provided.');
        }

        $jobIdsArray = explode(',', $jobIds);

        $allAssignments = [];

        foreach ($jobIdsArray as $jobId) {
            $assignment = $jabRepo->find($jobId);
            $this->denyAccessUnlessGranted(JobAssignmentVoter::GENERATE_PDF, $assignment);
            if ($assignment) {
                $allAssignments[] = $assignment;
            }
        }

        if (empty($allAssignments)) {
            throw $this->createNotFoundException('No assignments found for the provided job IDs.');
        }

        $bookings = [];
        foreach ($allAssignments as $jab) {
            $ref = $jab->getBookingRef();
            $bookingInfo = $this->mergedBookingService->getBookingInfo($ref);
            if ($bookingInfo) {
                if ($jab->getTaskType()) {
                    $bookingInfo->setActionType($jab->getTaskType());
                }
                $bookings[] = $bookingInfo;
            }
        }

        $fileName = sprintf('job_assign_batch_%s.pdf', (new DateTime())->format('Ymd_His'));

        return $this->pdfGeneratorService->generateFromTemplate(
            'admin/page/bookings/planning/job_assign_pdf.html.twig',
            [
                'bookings' => $bookings,
                'assignmentDate' => null,
                'assignments' => $allAssignments,
            ],
            $fileName,
            'portrait',
            'A3'
        );
    }

    /**
     */
    private function determineRedirectRoute(): string
    {
        $user = $this->getUser();

        if ($user instanceof BusinessLead) {
            return 'rcfa_booking_list';
        }

        if ($user instanceof User && in_array('ROLE_ADMIN', $user->getRoles())) {
            return 'admin_planning_list';
        }

        return 'admin_planning_list';
    }

   private function determineListTemplate(): string
    {
        $user = $this->getUser();

        if ($user instanceof BusinessLead) {
            return 'rcfa/page/booking/job_assignment/list.html.twig';
        }

        return 'admin/page/bookings/job_assignment/list.html.twig';
    }
}