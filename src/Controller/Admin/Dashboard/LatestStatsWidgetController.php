<?php

namespace App\Controller\Admin\Dashboard;


use App\Legacy\Repository\Booking\BookingRepository as LegacyBookingRepository;
use App\Repository\Booking\BookingRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

class LatestStatsWidgetController extends AbstractController
{
    /**
     * @var LegacyBookingRepository $legacyBookingRepository
     */
    private $legacyBookingRepository;

    /**
     * @var \App\Repository\Booking\BookingRepository
     */
    private $bookingRepository;

    public function __construct(
        LegacyBookingRepository $legacyBookingRepository,
        BookingRepository $bookingRepository
    ) {
        $this->legacyBookingRepository = $legacyBookingRepository;
        $this->bookingRepository = $bookingRepository;
    }

    public function latestBookingsWidgetAction()
    {
        /**
         * Find bookings
         */
        $bookings = $this->legacyBookingRepository->getLatestBookings(8);

        return $this->render('admin/page/dashboard/widget/latestStatsWidget/latestBookingsWidget.html.twig', [
          'bookings' => $bookings
        ]);
    }

    public function latestOnlineCheckinWidgetAction()
    {
        $bookings = $this->bookingRepository->findBy([], ['createdAt' => 'DESC'], 8);

        return $this->render('admin/page/dashboard/widget/latestStatsWidget/latestOnlineCheckinWidget.html.twig', [
          'bookings' => $bookings
        ]);
    }
}
