<?php


namespace App\Controller\Reporting;


use App\DTO\Pagination\Pagination;
use App\Repository\Vehicle\BusinessLeadRepository;
use App\Repository\Vehicle\SupplierRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Service\Booking\MergedBookingsPaginator;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Symfony\Component\HttpFoundation\RedirectResponse;
use DateTime;


class ReportingController extends AbstractController
{

    private $mergedBookingsPaginator;

    private $supplierRepository;

    private $businessLeadRepository;

    public function __construct(
        MergedBookingsPaginator $mergedBookingsPaginator,
        SupplierRepository $supplierRepository,
        BusinessLeadRepository $businessLeadRepository
    )
    {
        $this->mergedBookingsPaginator = $mergedBookingsPaginator;
        $this->supplierRepository = $supplierRepository;
        $this->businessLeadRepository = $businessLeadRepository;
    }

     /**
     * @Route("/reporting", name="sales_report_list")
     * @param $page
     */
     public function generateAction(Request $request): Response
    {
       $filters = $this->extractFilters($request);
        [$startDate, $endDate, $dateRange] = $this->resolveDates($filters['dateRange']);

        $page = (int) $request->query->get('page', 1);

        $bookings = $this->getFilteredBookings(
            $page,
            $startDate,
            $endDate,
            $filters['vehicleNumber'],
            $filters['supplierId'],
            $filters['businessLeadId']
        );

        return $this->render('admin/page/reporting/find.html.twig', [
            'bookings' => $bookings,
            'suppliers' => $this->supplierRepository->findAll(),
            'businessLeads' => $this->businessLeadRepository->findAll(),
            'filters' => array_merge($filters, ['dateRange' => $dateRange])
        ]);
    }

    /**
     * @Route("/reporting/export", name="generate_report_excel")
     */
    public function exportExcel(Request $request): Response
    {
        $filters = $this->extractFilters($request);
        [$startDate, $endDate] = $this->resolveDates($filters['dateRange']);

        $bookings = $this->getFilteredBookings(
            1,
            $startDate,
            $endDate,
            $filters['vehicleNumber'],
            $filters['supplierId'],
            $filters['businessLeadId']
        );
        $rows = count($bookings) + 30;
        $memoryLimit = (int) ini_get('memory_limit');

        if ($rows > $memoryLimit) {
            $this->addFlash('error', 'The report is too large to be generated. Please reduce the date range or vehicle number.');
            return $this->redirectToRoute('generate_report');

        }

        return new StreamedResponse(function() use ($bookings) {


            $excel = new \PHPExcel();
            $sheet = $excel->setActiveSheetIndex(0);

            $sheet->setCellValue('A1', 'Date Out')
                ->setCellValue('B1', 'Date In')
                ->setCellValue('C1', 'Rental Days')
                ->setCellValue('D1', 'Collected Amount')
                ->setCellValue('E1', 'Disbursement amount to supplier')
                ->setCellValue('F1', 'Disbursement amount to agents');

            foreach (range('A', 'F') as $col) {
                $sheet->getColumnDimension($col)->setAutoSize(true);
            }

            $row = 2;

            foreach ($bookings as $booking) {
                $pickupDate = $booking->getBooking()->getPickupDate();
                $returnDate = $booking->getBooking()->getReturnDate();
                $pickupDateOnly = clone $pickupDate;
                $returnDateOnly = clone $returnDate;
                $pickupDateOnly->setTime(0, 0, 0);
                $returnDateOnly->setTime(0, 0, 0);
                $interval = $pickupDateOnly->diff($returnDateOnly);
                $rentalDays = $interval->days;
                $rentalDays = $rentalDays === 0 ? 1 : $rentalDays;
                $collectedAmount = $booking->getBooking()->getBilling()->getGrandTotal();
                $supplierRatePerDay = $booking->getBooking()->getSupplierRatePerDay();
                $businessLeadFeeAmount = $booking->getBooking()->getBilling()->getRcfaFee();

                $sheet->setCellValue('A' . $row, $pickupDate->format('d/m/Y'))
                    ->setCellValue('B' . $row, $returnDate->format('d/m/Y'))
                    ->setCellValue('C' . $row, $rentalDays)
                    ->setCellValue('D' . $row, $collectedAmount)
                    ->setCellValue('E' . $row, $supplierRatePerDay)
                    ->setCellValue('F' . $row, $businessLeadFeeAmount);

                $row++;
            }
            $sheet->setCellValue('C' . $row, 'Total')
                ->setCellValue('D' . $row, '=SUM(D2:D' . ($row - 1) . ')')
                ->setCellValue('E' . $row, '=SUM(E2:E' . ($row - 1) . ')')
                ->setCellValue('F' . $row, '=SUM(F2:F' . ($row - 1) . ')');

            $sheet->getStyle('C' . $row . ':F' . $row)->getFont()->setBold(true);

            $writer = \PHPExcel_IOFactory::createWriter($excel, 'Excel2007');
            $writer->save('php://output');

        }, 200, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Content-Disposition' => 'attachment; filename="reporting.xlsx"',
            'Cache-Control' => 'max-age=0',
        ]);
    }

    private function extractFilters(Request $request): array
    {
        $dateRange = $request->get('dateRange');
        $vehicleNumber = $request->get('vehicleNumber');

        $supplierId = $request->get('supplierId');
        $supplierId = $supplierId !== null ? (int)$supplierId : null;

        $businessLeadId = $request->get('businessLeadId');
        $businessLeadId = $businessLeadId !== null ? (int)$businessLeadId : null;

        return [
            'dateRange' => $dateRange,
            'vehicleNumber' => $vehicleNumber,
            'supplierId' => $supplierId,
            'businessLeadId' => $businessLeadId,
        ];
    }
    private function resolveDates(?string $dateRange): array
    {
        if ($dateRange) {
            $dates = explode(' - ', $dateRange);
            $startDate = \DateTime::createFromFormat('d/m/Y', $dates[0]);
            $endDate = \DateTime::createFromFormat('d/m/Y', $dates[1]);
        } else {
            $startDate = new \DateTime('yesterday');
            $endDate = new \DateTime('+60 days');
            $dateRange = $startDate->format('d/m/Y') . ' - ' . $endDate->format('d/m/Y');
        }

        $startDate->setTime(0, 0, 0);
        $endDate->setTime(23, 59, 59);

        return [$startDate, $endDate, $dateRange];
    }

    private function getFilteredBookings(
        int $page,
        \DateTime $startDate,
        \DateTime $endDate,
        ?string $vehicleNumber,
        ?int $supplierId,
        ?int $businessLeadId
    ): array {
        $items = $this->mergedBookingsPaginator
            ->getPaginatedMergedBookings(
                $page,
                $startDate,
                $endDate,
                null,
                null,
                null,
                $vehicleNumber,
                null,
                $supplierId,
                $businessLeadId
            )
            ->getItems();

        return array_filter($items, function ($item) {
            return $item->getActionType() === 'Pickup';
        });
    }
}
