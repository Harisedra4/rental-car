<?php

namespace App\Controller\Admin\Booking;


use App\DTO\CarVerification\CarVerification;
use App\Entity\Equipment\Extras;
use App\Entity\Returns\Returns;
use App\Entity\Equipment\Equipment;
use App\Form\Booking\CarVerificationReturnFormType;
use App\Service\Booking\MergedBookingService;
use App\Service\Booking\RetrieveBookingManager;
use App\Service\Returns\CheckinValidatorResolver;
use App\Service\Returns\RetrieveReturnsManager;
use DateTime;
use Doctrine\ORM\EntityManagerInterface;
use Exception;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Sensio\Bundle\FrameworkExtraBundle\Configuration\IsGranted;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Security\Core\User\UserInterface;

class ReturnController extends AbstractController
{
    /**
     * @var EntityManagerInterface $entityManager
     */
    protected $entityManager;

    /**
     * @var RetrieveReturnsManager $retrieveReturnsManager
     */
    protected $retrieveReturnsManager;

    /**
     * @var RetrieveBookingManager $retrieveBookingManager
     */
    protected $retrieveBookingManager;
    /**
     * @var MergedBookingService
     */
    private $mergedBookingService;
    /**
     * @var CheckinValidatorResolver
     */
    private $checkinValidatorResolver;

    public function __construct(
        EntityManagerInterface $entityManager,
        RetrieveReturnsManager $retrieveReturnsManager,
        RetrieveBookingManager $retrieveBookingManager, MergedBookingService $mergedBookingService, CheckinValidatorResolver $checkinValidatorResolver
    ) {
        $this->entityManager = $entityManager;
        $this->retrieveReturnsManager = $retrieveReturnsManager;
        $this->retrieveBookingManager = $retrieveBookingManager;
        $this->mergedBookingService = $mergedBookingService;
        $this->checkinValidatorResolver = $checkinValidatorResolver;
    }

    /**
     * @Route("/bookings/checkin", name="admin_return_list")
     */
    public function indexAction(Request $request)
    {
        $dateFrom = $request->get('date-from');
        $dateTo = $request->get('date-to');

        $bookings = $this->retrieveReturnsManager->getReturns($dateFrom, $dateTo);

        return $this->render('admin/page/returns/list.html.twig', [
          'bookings' => $bookings,
          'dateFrom'  => $dateFrom,
          'dateTo'    => $dateTo
        ]);
    }

    /**
     * @Route("/booking/{bookingRef}/checkin", name="admin_return_create")
     */
    public function createAction(
        $bookingRef,
        Request $request,
        UserInterface $user = null
    ) {
        $bookingInfo = $this->mergedBookingService->getBookingInfo($bookingRef);
        $validator = $this->checkinValidatorResolver->getValidator($bookingInfo);

        try {
            $validator->isReadyForCheckin($bookingInfo);
        } catch (Exception $e) {
            $this->addFlash('error', $e->getMessage());
            $referer = $request->headers->get('referer');
            return $this->redirect($referer ?? $this->generateUrl('admin_pickup_list'));
        }

        $booking = $bookingInfo->getCommonBooking();
        if ($booking && $booking->getReturns() && $booking->getReturns()->getId()){
            return $this->redirectToRoute('admin_return_update', [
                'bookingRef' => $bookingInfo->getReference(),
                'returnId' => $booking->getReturns()->getId()
            ]);
        }

        $carVerification = new CarVerification();
        $carVerification->setOdometer($bookingInfo->getCommonBooking()->getPickup()->getOdometer());
        $form = $this->createForm(CarVerificationReturnFormType::class, $carVerification, [
            'previousOdometer' => (int) $bookingInfo->getCommonBooking()->getPickup()->getOdometer()
        ]);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $equipment = new Equipment();
            $equipment
                ->setSpareWheel($carVerification->isSpareWheel())
                ->setLiftingJack($carVerification->isLiftingJack())
                ->setToolKit($carVerification->isToolKit())
                ->setAerial($carVerification->isAerial())
                ->setFireExtinguisher($carVerification->isFireExtinguisher())
                ->setCigaretteLighter($carVerification->isCigaretteLighter())
                ->setWheelDisk($carVerification->isWheelDisk())
                ->setTriangle($carVerification->isTriangle())
                ->setFuel($carVerification->isFuel())
            ;
            $extras = new Extras();
            $extras
                ->setRackroof($carVerification->isRoofRack())
                ->setBabySeat($carVerification->isBabySeat())
                ->setPram($carVerification->isPrams())
                ->setGps($carVerification->isGps())
                ->setWifi($carVerification->isWifi())
                ->setOneWayReturn($carVerification->isOneWayReturn())
                ->setOddHours($carVerification->isOddHours())
                ->setAddDriver($carVerification->isAdditionalDriver())
            ;

            $checkin = new Returns();
            $checkin
                ->setBooking($bookingInfo->getCommonBooking())
                ->setOdometer($carVerification->getOdometer())
                ->setComment($carVerification->getComment())
                ->setEquipment($equipment)
                ->setCollectedBy($user)
            ;
            $uploadedFiles = $form->get('file')->getData();
            if ($uploadedFiles) {
                $uploadDir = $this->getParameter('kernel.project_dir') . '/public/upload/returns';
                if (!is_dir($uploadDir)) {
                    mkdir($uploadDir, 0775, true);
                }
                $uploadedFiles = is_array($uploadedFiles) ? $uploadedFiles : [$uploadedFiles];
                $savedNames = [];
                foreach ($uploadedFiles as $uploadedFile) {
                    if (!$uploadedFile) {
                        continue;
                    }
                    $originalName = pathinfo($uploadedFile->getClientOriginalName(), PATHINFO_FILENAME);
                    $extension = $uploadedFile->guessExtension() ?: $uploadedFile->getClientOriginalExtension();
                    $newFilename = sprintf('%s_%s.%s', $originalName, uniqid(), $extension);
                    $uploadedFile->move($uploadDir, $newFilename);
                    $savedNames[] = $newFilename;
                }
                if (!empty($savedNames)) {
                    $checkin->setPicturesFileName(implode(',', $savedNames));
                }
            }

            $this->entityManager->persist($checkin);
            $this->entityManager->persist($extras);
            $this->entityManager->flush();

            $this->addFlash('success', 'Checkin has been recorded.');

            return $this->redirectToRoute('admin_payment_create', [
                'bookingRef' => $bookingRef
            ]);
        }

        return $this->render('admin/page/returns/returns.html.twig', [
            'form' => $form->createView(),
            'bookingInfo' => $bookingInfo
        ]);
    }

    /**
     * @Route("/booking/{bookingRef}/checkin/{returnId}", name="admin_return_update")
     *
     *  @IsGranted("ROLE_SUPER_ADMIN")
     *
     * @param $bookingRef
     * @param $returnId
     * @param Request $request
     * @param UserInterface $user
     * @return RedirectResponse|Response
     */
    public function updateAction(
        $bookingRef,
        $returnId,
        Request $request,
        UserInterface $user
    ) {
        $bookingInfo = $this->mergedBookingService->getBookingInfo($bookingRef);
        $validator = $this->checkinValidatorResolver->getValidator($bookingInfo);

        try {
            $validator->isReadyForCheckin($bookingInfo);
        } catch (Exception $e) {
            $this->addFlash('error', $e->getMessage());
            $referer = $request->headers->get('referer');
            return $this->redirect($referer ?? $this->generateUrl('admin_pickup_list'));
        }

        $returns = $bookingInfo->getCommonBooking()->getReturns();
        $extras = $returns->getExtras();

        $carVerification = CarVerification::create(
            $returns->getOdometer(),
            $returns->getComment(),
            $returns->getEquipment()->getSpareWheel(),
            $returns->getEquipment()->getLiftingJack(),
            $returns->getEquipment()->getToolKit(),
            $returns->getEquipment()->getAerial(),
            $returns->getEquipment()->getFireExtinguisher(),
            $returns->getEquipment()->getCigaretteLighter(),
            $returns->getEquipment()->getWheelDisk(),
            $returns->getEquipment()->getTriangle(),
            $returns->getEquipment()->getFuel(),
            $extras ? $extras->getRackroof() : false,
            $extras ? $extras->getBabySeat() : false,
            $extras ? $extras->getPram() : false,
            $extras ? $extras->getGps() : false,
            $extras ? $extras->getWifi() : false,
            $extras ? $extras->getOneWayReturn() : false,
            $extras ? $extras->getOddHours() : false,
            $extras ? $extras->getAddDriver() : false,
            false,
            null
        );

        $carVerification->setOdometer($returns->getOdometer());
        $form = $this->createForm(CarVerificationReturnFormType::class, $carVerification, [
            'previousOdometer' => (int) $bookingInfo->getCommonBooking()->getPickup()->getOdometer()
        ]);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $returns->getEquipment()
                ->setSpareWheel($carVerification->isSpareWheel())
                ->setLiftingJack($carVerification->isLiftingJack())
                ->setToolKit($carVerification->isToolKit())
                ->setAerial($carVerification->isAerial())
                ->setFireExtinguisher($carVerification->isFireExtinguisher())
                ->setCigaretteLighter($carVerification->isCigaretteLighter())
                ->setWheelDisk($carVerification->isWheelDisk())
                ->setTriangle($carVerification->isTriangle())
                ->setFuel($carVerification->isFuel())
            ;

            // Update or create Extras entity
            if (!$extras) {
                $extras = new Extras();
                $returns->setExtras($extras);
            }

            $extras
                ->setRackroof($carVerification->isRoofRack())
                ->setBabySeat($carVerification->isBabySeat())
                ->setPram($carVerification->isPrams())
                ->setGps($carVerification->isGps())
                ->setWifi($carVerification->isWifi())
                ->setOneWayReturn($carVerification->isOneWayReturn())
                ->setOddHours($carVerification->isOddHours())
                ->setAddDriver($carVerification->isAdditionalDriver())
            ;

            $uploadedFiles = $form->get('file')->getData();
            $existingNames = $returns->getPicturesFileName() ? array_filter(array_map('trim', explode(',', $returns->getPicturesFileName()))) : [];
            if ($uploadedFiles) {
                $uploadDir = $this->getParameter('kernel.project_dir') . '/public/upload/returns';
                if (!is_dir($uploadDir)) {
                    mkdir($uploadDir, 0775, true);
                }
                $uploadedFiles = is_array($uploadedFiles) ? $uploadedFiles : [$uploadedFiles];
                $savedNames = $existingNames;
                foreach ($uploadedFiles as $uploadedFile) {
                    if (!$uploadedFile) {
                        continue;
                    }
                    $originalName = pathinfo($uploadedFile->getClientOriginalName(), PATHINFO_FILENAME);
                    $extension = $uploadedFile->guessExtension() ?: $uploadedFile->getClientOriginalExtension();
                    $newFilename = sprintf('%s_%s.%s', $originalName, uniqid(), $extension);
                    $uploadedFile->move($uploadDir, $newFilename);
                    $savedNames[] = $newFilename;
                }
                if (!empty($savedNames)) {
                    $returns->setPicturesFileName(implode(',', $savedNames));
                }
            }

            $returns
                ->setOdometer($carVerification->getOdometer())
                ->setComment($carVerification->getComment())
                ->setCollectedBy($user)
            ;

            $this->entityManager->persist($returns);
            $this->entityManager->persist($extras);
            $this->entityManager->flush();

            $this->addFlash('success', 'Return update was successful');

            return $this->redirectToRoute('admin_payment_create', [
                'bookingRef' => $bookingRef
            ]);
        }

        return $this->render('admin/page/returns/returns.html.twig', [
            'form' => $form->createView(),
            'picturesFileName' => $returns->getPicturesFileName()
        ]);
    }
}
