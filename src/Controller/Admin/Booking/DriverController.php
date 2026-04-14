<?php

declare(strict_types=1);

namespace App\Controller\Admin\Booking;

use App\Entity\Driver\Driver;
use App\Form\Driver\DriverFormType;
use App\Service\Booking\SaveBookingManager;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class DriverController extends AbstractController
{
    /**
     * @var EntityManagerInterface
     */
    private $entityManager;
    /**
     * @var SaveBookingManager
     */
    private $saveBookingManager;

    public function __construct(
        EntityManagerInterface $entityManager,
        SaveBookingManager $saveBookingManager
    ) {
        $this->entityManager = $entityManager;
        $this->saveBookingManager = $saveBookingManager;
    }


    /**
     * @Route("/driver/{driver}/edit", name="admin_driver_edit")
     */
    public function editDriver(Driver $driver, Request $request): Response
    {
        $booking = $driver->getBooking();
        $bookingRef = $booking->getReference();

        // Determine driver number (1 or 2)
        $drivers = $booking->getDrivers()->toArray();
        $driverNum = array_search($driver, $drivers, true) + 1;

        $form = $this->createForm(DriverFormType::class, $driver);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // Save driver data
            $this->entityManager->flush();

            // Handle file uploads
            $passportFile = $form->get('attachmentPassport')->getData();
            if ($passportFile) {
                $this->saveBookingManager->saveAttachments(
                    $bookingRef,
                    $passportFile,
                    $driverNum,
                    SaveBookingManager::UPLOAD_PASSPORT
                );
            }

            $licenseFile = $form->get('attachmentLicense')->getData();
            if ($licenseFile) {
                $this->saveBookingManager->saveAttachments(
                    $bookingRef,
                    $licenseFile,
                    $driverNum,
                    SaveBookingManager::UPLOAD_DRIVING_LISCENSE
                );
            }

            $this->addFlash('success', sprintf('Driver #%d information updated successfully.', $driverNum));
            return $this->redirectToRoute('admin_bookings_view', ['bookingRef' => $bookingRef]);
        }

        return $this->render('admin/page/driver/edit.html.twig', [
            'form' => $form->createView(),
            'driver' => $driver,
            'driverNum' => $driverNum,
            'bookingRef' => $bookingRef
        ]);
    }
}
