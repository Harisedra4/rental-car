<?php

namespace App\Controller\Admin\Booking;


use App\DTO\CarVerification\CarVerification;
use App\Entity\Equipment\Equipment;
use App\Entity\Equipment\Extras;
use App\Entity\Pickup\Pickup;
use App\Form\Booking\CarVerificationPickupFormType;
use App\Legacy\Repository\Car\CarRepository;
use App\Service\Booking\MergedBookingService;
use App\Service\Booking\RetrieveBookingManager;
use App\Service\Pickup\ManualBookingPickupDefaultsApplier;
use App\Service\Pickup\PickupValidatorResolver;
use App\Service\Pickup\RetrievePickupManager;
use Doctrine\ORM\EntityManagerInterface;
use Exception;
use Sensio\Bundle\FrameworkExtraBundle\Configuration\IsGranted;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Core\User\UserInterface;


class PickupController extends AbstractController
{

    /**
     * @var EntityManagerInterface $entityManager
     */
    protected $entityManager;

    /**
     * @var RetrievePickupManager $retrievePickupManager
     */
    protected $retrievePickupManager;

    /**
     * @var RetrieveBookingManager $retrieveBookingManager
     */
    protected $retrieveBookingManager;

    /**
     * @var CarRepository $carRepository
     */
    protected $carRepository;
    /**
     * @var MergedBookingService
     */
    private $mergedBookingService;

    /**
     * @var PickupValidatorResolver
     */
    private $pickupValidatorResolver;
    /**
     * @var ManualBookingPickupDefaultsApplier
     */
    private $manualBookingPickupDefaultsApplier;

    /**
     * PickupController constructor.
     *
     * @param EntityManagerInterface $entityManager
     * @param RetrievePickupManager $retrievePickupManager
     * @param RetrieveBookingManager $retrieveBookingManager
     * @param CarRepository $carRepository
     * @param MergedBookingService $mergedBookingService
     * @param PickupValidatorResolver $pickupValidatorResolver
     * @param ManualBookingPickupDefaultsApplier $manualBookingPickupDefaultsApplier
     */
    public function __construct(
        EntityManagerInterface $entityManager,
        RetrievePickupManager  $retrievePickupManager,
        RetrieveBookingManager $retrieveBookingManager,
        CarRepository          $carRepository,
        MergedBookingService $mergedBookingService,
        PickupValidatorResolver $pickupValidatorResolver,
        ManualBookingPickupDefaultsApplier $manualBookingPickupDefaultsApplier
    ) {
        $this->entityManager          = $entityManager;
        $this->retrievePickupManager = $retrievePickupManager;
        $this->retrieveBookingManager = $retrieveBookingManager;
        $this->carRepository          = $carRepository;
        $this->mergedBookingService = $mergedBookingService;
        $this->pickupValidatorResolver = $pickupValidatorResolver;
        $this->manualBookingPickupDefaultsApplier = $manualBookingPickupDefaultsApplier;
    }


    /**
     * @Route("/pickup/upload-photo", name="admin_pickup_upload_photo", methods={"POST"})
     */
    public function uploadPhotoAction(Request $request): JsonResponse
    {
        $file = $request->files->get('photo') ?? $request->files->get('file');
        if (!$file) {
            return new JsonResponse(['error' => 'Aucun fichier reçu.'], 400);
        }

        if (!$file->isValid()) {
            $msg = $file->getErrorMessage();
            if ($file->getError() === \UPLOAD_ERR_INI_SIZE || $file->getError() === \UPLOAD_ERR_FORM_SIZE) {
                return new JsonResponse([
                    'error' => 'Fichier trop volumineux. Le serveur limite la taille des uploads. Demandez à l’administrateur d’augmenter upload_max_filesize et post_max_size (php.ini) à au moins 12 Mo.',
                ], 400);
            }
            return new JsonResponse(['error' => $msg ?: 'Le fichier n’a pas pu être reçu.'], 400);
        }

        $maxSize = 12 * 1024 * 1024; // 12 Mo
        if ($file->getSize() > $maxSize) {
            return new JsonResponse(['error' => 'Le fichier ne doit pas dépasser 12 Mo.'], 400);
        }

        $mimeType = $file->getMimeType();
        $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        if (!$mimeType || !in_array($mimeType, $allowedTypes, true)) {
            return new JsonResponse(['error' => 'Type de fichier non autorisé. Utilisez une image (JPEG, PNG, GIF, WebP).'], 400);
        }

        $uploadDir = $this->getParameter('kernel.project_dir') . '/public/upload/pickups';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0775, true);
        }

        $originalName = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
        $extension = $file->guessExtension() ?: $file->getClientOriginalExtension();
        $newFilename = sprintf('%s_%s.%s', $originalName, uniqid(), $extension ?: 'jpg');
        $file->move($uploadDir, $newFilename);

        return new JsonResponse(['filename' => $newFilename]);
    }

    /**
     * @Route("/bookings/checkout", name="admin_pickup_list")
     */
    public function indexAction(Request $request)
    {
        $dateFrom = $request->get('date-from');
        $dateTo = $request->get('date-to');

        $bookings = $this->retrievePickupManager->getPickup($dateFrom, $dateTo);

        return $this->render('admin/page/pickup/list.html.twig', [
            'bookings'  => $bookings,
            'dateFrom'  => $dateFrom,
            'dateTo'    => $dateTo
        ]);
    }



    /**
     * @Route("/booking/{bookingRef}/checkout", name="admin_pickup_create")
     *
     * @param $bookingRef
     * @param Request $request
     * @param UserInterface|null $user
     * @return RedirectResponse|Response
     */
    public function createAction(
        $bookingRef,
        Request $request,
        UserInterface $user = null
    ) {
        $bookingInfo = $this->mergedBookingService->getBookingInfo($bookingRef);
        $validator = $this->pickupValidatorResolver->getValidator($bookingInfo);

        try {
            $validator->isReadyForPickup($bookingInfo);
        } catch (Exception $e) {
            $this->addFlash('error', $e->getMessage());
            $referer = $request->headers->get('referer');
            return $this->redirect($referer ?? $this->generateUrl('admin_pickup_list'));
        }


        $selectedCar = $bookingInfo->getVehicle()->getLegacyModel();
        $booking = $bookingInfo->getCommonBooking();

        if ($booking && $booking->getPickup() && $booking->getPickup()->getId()){
            return $this->redirectToRoute('admin_pickup_update', [
                'bookingRef' => $bookingInfo->getReference(),
                'pickupId' => $booking->getPickup()->getId()
            ]);
        }

        $carVerification = new CarVerification();
        $this->manualBookingPickupDefaultsApplier->apply($bookingInfo, $carVerification);
        $form = $this->createForm(CarVerificationPickupFormType::class, $carVerification, [
            'cars' => $this->carRepository->getCars(),
            'selectedCar' => $selectedCar->getItemSku()
        ]);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // Create Equipment entity (base equipment only)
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

            // Create Extras entity (additional services)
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

            $pickup = new Pickup();
            $pickup
              ->setBooking($booking)
              ->setOdometer($carVerification->getOdometer())
              ->setComment($carVerification->getComment())
              ->setEquipment($equipment)
              ->setExtras($extras)
              ->setDeliveredBy($user)
            ;

            $uploadedNamesRaw = $form->get('uploadedFileNames')->getData();
            if (is_string($uploadedNamesRaw) && $uploadedNamesRaw !== '') {
                $savedNames = array_values(array_filter(array_map('trim', explode(',', $uploadedNamesRaw))));
                $savedNames = array_slice($savedNames, 0, 10);
                if (!empty($savedNames)) {
                    $pickup->setPicturesFileName(implode(',', $savedNames));
                }
            }

            $booking->setRegistrationNumber($bookingInfo->getVehicle()->getNumber());

            $this->entityManager->persist($booking);
            $this->entityManager->persist($equipment);
            $this->entityManager->persist($extras);
            $this->entityManager->persist($pickup);
            $this->entityManager->flush();

//            /**
//             * Update car reference in legacy db if car choice updated
//             */
//            if ($selectedCar->getItemSku() != $form->get('car')->getData()) {
//                $this->carRepository->updateCar(
//                    $bookingInfo->getBooking()->getBookingReference(),
//                    $selectedCar->getItemSku(),
//                    $form->get('car')->getData()
//                );
//            }

            $this->addFlash('success', 'Pickup was successfull');

            return $this->redirectToRoute('admin_payment_create', [
              'bookingRef' => $bookingRef
            ]);
        }

        return $this->render('admin/page/pickup/pickup.html.twig', [
            'form' => $form->createView(),
            'bookingInfo' => $bookingInfo
        ]);
    }

    /**
     * @Route("/booking/{bookingRef}/checkout/{pickupId}", name="admin_pickup_update")
     *
     *  @IsGranted("ROLE_SUPER_ADMIN")
     *
     * @param $bookingRef
     * @param $pickupId
     * @param Request $request
     * @param UserInterface $user
     * @return RedirectResponse|Response
     */
    public function updateAction(
        $bookingRef,
        $pickupId,
        Request $request,
        UserInterface $user
    ) {
        $bookingInfo = $this->mergedBookingService->getBookingInfo($bookingRef);
        $validator = $this->pickupValidatorResolver->getValidator($bookingInfo);

        try {
            $validator->isReadyForPickup($bookingInfo);
        } catch (Exception $e) {
            $this->addFlash('error', $e->getMessage());
            $referer = $request->headers->get('referer');
            return $this->redirect($referer ?? $this->generateUrl('admin_pickup_list'));
        }

        $booking = $bookingInfo->getCommonBooking();

        if (is_null($booking) ||
            is_null($booking->getPickup()) ||
            $booking->getPickup()->getId() != $pickupId
        ) {
            $this->addFlash('error', sprintf('Booking Reference %s : Error with pickup %s', $bookingRef, $pickupId));
            return $this->redirectToRoute('admin_pickup_list');
        }

        $selectedCar = $bookingInfo->getVehicle()->getLegacyModel();
        $pickup = $booking->getPickup();
        $extras = $pickup->getExtras();

        $carVerification = CarVerification::create(
            $pickup->getOdometer(),
            $pickup->getComment(),
            $pickup->getEquipment()->getSpareWheel(),
            $pickup->getEquipment()->getLiftingJack(),
            $pickup->getEquipment()->getToolKit(),
            $pickup->getEquipment()->getAerial(),
            $pickup->getEquipment()->getFireExtinguisher(),
            $pickup->getEquipment()->getCigaretteLighter(),
            $pickup->getEquipment()->getWheelDisk(),
            $pickup->getEquipment()->getTriangle(),
            $pickup->getEquipment()->getFuel(),
            $extras ? $extras->getRackroof() : false,
            $extras ? $extras->getBabySeat() : false,
            $extras ? $extras->getPram() : false,
            $extras ? $extras->getGps() : false,
            $extras ? $extras->getWifi() : false,
            $extras ? $extras->getOneWayReturn() : false,
            $extras ? $extras->getOddHours() : false,
            $extras ? $extras->getAddDriver() : false,
            false,
            $booking->getRegistrationNumber()
        );

        $form = $this->createForm(CarVerificationPickupFormType::class, $carVerification, [
            'cars' => $this->carRepository->getCars(),
            'selectedCar' => $selectedCar->getItemSku()
        ]);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // Update Equipment (base equipment only)
            $pickup->getEquipment()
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
                $pickup->setExtras($extras);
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

            $existingNames = $pickup->getPicturesFileName() ? array_filter(array_map('trim', explode(',', $pickup->getPicturesFileName()))) : [];
            $uploadedNamesRaw = $form->get('uploadedFileNames')->getData();
            if (is_string($uploadedNamesRaw) && $uploadedNamesRaw !== '') {
                $newNames = array_values(array_filter(array_map('trim', explode(',', $uploadedNamesRaw))));
                $newNames = array_slice($newNames, 0, 10);
                $savedNames = array_values(array_unique(array_merge($existingNames, $newNames)));
                if (!empty($savedNames)) {
                    $pickup->setPicturesFileName(implode(',', $savedNames));
                }
            }

            $pickup
                ->setOdometer($carVerification->getOdometer())
                ->setComment($carVerification->getComment())
                ->setDeliveredBy($user)
            ;

            $booking->setRegistrationNumber($bookingInfo->getVehicle()->getNumber());

            $this->entityManager->persist($booking);
            $this->entityManager->persist($extras);
            $this->entityManager->persist($pickup);
            $this->entityManager->flush();

//            /**
//             * Update car reference in legacy db if car choice updated
//             */
//            if ($selectedCar->getCarReference()->getCode() != $form->get('car')->getData()) {
//                $this->carRepository->updateCar(
//                    $bookingDTO->getLegacyBooking()->getBookingReference(),
//                    $selectedCar->getCarReference()->getCode(),
//                    $form->get('car')->getData()
//                );
//            }

            $this->addFlash('success', 'Pickup update was successful');

            return $this->redirectToRoute('admin_payment_create', [
                'bookingRef' => $bookingRef
            ]);
        }

        return $this->render('admin/page/pickup/pickup.html.twig', [
            'form' => $form->createView(),
            'bookingInfo' => $bookingInfo,
            'picturesFileName' => $pickup->getPicturesFileName()
        ]);
    }
}
