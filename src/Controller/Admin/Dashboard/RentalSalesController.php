<?php

namespace App\Controller\Admin\Dashboard;

use App\DTO\Pagination\Pagination;
use App\Entity\Booking\ManualBooking;
use App\Entity\Booking\Renter;
use App\Form\Booking\ManualBookingFormType;
use App\Legacy\Repository\Renter\RenterRepository as LegacyRenterRepository;
use App\Model\Pagination\Criteria;
use App\Repository\Booking\ManualBookingRepository;
use App\Repository\Booking\RenterRepository;
use App\Repository\Vehicle\SupplierRepository;
use App\Service\Booking\MergedBookingsPaginator;
use App\Service\Renter\RenterManager;
use App\Wp\Entity\IdriveCarRentalCustomers;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\NonUniqueResultException;
use Doctrine\ORM\NoResultException;
use Doctrine\Persistence\ManagerRegistry;
use Psr\Log\LoggerInterface;
use Symfony\Bridge\Twig\Mime\TemplatedEmail;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\Mailer\Exception\TransportExceptionInterface;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;

/**
 * @Route("/rental-sales", name="admin_rental_sales_")
 */
class RentalSalesController extends AbstractController
{
    private $mergedBookingsPaginator;
    private $entityManager;
    private $legacyRenterRepository;
    private $renterRepository;
    /**
     * @var SupplierRepository
     */
    private $supplierRepository;

    public function __construct(
        MergedBookingsPaginator $mergedBookingsPaginator,
        EntityManagerInterface  $entityManager,
        LegacyRenterRepository  $legacyRenterRepository,
        RenterRepository        $renterRepository,
        SupplierRepository      $supplierRepository
    )
    {
        $this->mergedBookingsPaginator = $mergedBookingsPaginator;
        $this->entityManager = $entityManager;
        $this->legacyRenterRepository = $legacyRenterRepository;
        $this->renterRepository = $renterRepository;
        $this->supplierRepository = $supplierRepository;
    }

    /**
     * @Route("/{page<\d+>?1}", name="index")
     *
     * @param $page
     *
     * @param Request $request
     * @return Response
     */
    public function indexAction($page, Request $request): Response
    {
        $dateRange = $request->get('dateRange');
        $vehicleNumber = $request->get('vehicleNumber');
        $supplierId = $request->get('supplierId');

        $startDate = null;
        $endDate = null;

        if ($dateRange) {
            $dates = explode(' - ', $dateRange);
            if (count($dates) === 2) {
                $startDate = \DateTime::createFromFormat('d/m/Y', $dates[0]);
                $endDate = \DateTime::createFromFormat('d/m/Y', $dates[1]);
            }
        } else {
            // Set default date range if none provided
            $startDate = new \DateTime('first day of January this year');
            $endDate = new \DateTime('today');
            $dateRange = $startDate->format('d/m/Y') . ' - ' . $endDate->format('d/m/Y');
        }

        // Get rental sales data
        $rentalSales = $this->mergedBookingsPaginator->getRentalSales(
            $startDate,
            $endDate,
            $vehicleNumber,
            $supplierId !== '' ? $supplierId : null
        );

        // Calculate totals for summary
        $totalGrandTotal = 0;
        $totalPayout = 0;
        $totalNet = 0;
        $totalDays = 0;
        foreach ($rentalSales as $sale) {
            $totalGrandTotal += $sale->getTotal();
            $totalPayout += $sale->getPayout();
            $totalNet += $sale->getNet();
            $totalDays += $sale->getDays();
        }

        $averageNet = $totalDays > 0 ? $totalNet / $totalDays : 0;

        // Get all suppliers
        $suppliers = $this->supplierRepository->findBy([], ['name' => 'ASC']);

        return $this->render('admin/page/dashboard/rental-sales/list.html.twig', [
            'bookings' => ['items' => $rentalSales],
            'suppliers' => $suppliers,
            'filters' => [
                'dateRange' => $dateRange,
                'supplierId' => $supplierId,
                'vehicleNumber' => $vehicleNumber
            ],
            'summary' => [
                'totalDays' => $totalDays,
                'totalGrandTotal' => $totalGrandTotal,
                'totalPayout' => $totalPayout,
                'totalNet' => $totalNet,
                'averageNet' => $averageNet
            ]
        ]);
    }
}
