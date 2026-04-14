<?php

namespace App\Controller\Admin\Dashboard;


use App\Legacy\Repository\Booking\BookingRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

class MonthlyGraphWidgetController extends AbstractController
{

    /**
     * @var \App\Legacy\Repository\Booking\BookingRepository
     */
    private $bookingRepository;

    public function __construct(BookingRepository $bookingRepository)
    {
        $this->bookingRepository = $bookingRepository;
    }

    public function monthlyGraphWidgetAction()
    {
        $graphData = [];

        $bookingsMonthly = $this->bookingRepository->getBookingMonthly();

        for ($i = 12; $i > 0; $i--)
        {
            $timestamp  = strtotime( date( 'Y-m-01' )." -$i months");
            $year       = (int) date("Y", $timestamp);
            $month      = (int) date("m", $timestamp);
            $monthName  = sprintf('%s %s', date("M", $timestamp), $year);

            $bookingStatsForMonth = (isset($bookingsMonthly[$year][$month])) ?
                $bookingsMonthly[$year][$month] :
                0
            ;

            $graphData[] = [$monthName, $bookingStatsForMonth];
        }

        return $this->render('admin/page/dashboard/widget/MonthlyGraphWidget/monthlyGraphWidget.html.twig', [
            'graphDataMonthly' => $graphData
        ]);
    }
}