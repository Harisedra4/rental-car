<?php

namespace App\Service\Notification;

use App\Entity\Vehicle\Vehicle;
use App\Model\Booking\BookingInfo;
use App\Repository\JobAssignmentRepository;

class PlanningNotificationService
{
    private $notificationChannelResolver;
    private $jobAssignmentRepository;

    public function __construct(
        NotificationChannelResolver $notificationChannelResolver,
        JobAssignmentRepository $jobAssignmentRepository
    ) {
        $this->notificationChannelResolver = $notificationChannelResolver;
        $this->jobAssignmentRepository = $jobAssignmentRepository;
    }

    /**
     * Notification client (email + WhatsApp) sur changement de statut planning.
     */
    public function notifyCustomerOnStatusChange(BookingInfo $booking, string $status): void
    {
        $renter = $booking->getRenter();
        if (!$renter) {
            return;
        }

        $customerName  = method_exists($renter, 'getFullName') ? $renter->getFullName() : (string) $renter;
        $customerEmail = method_exists($renter, 'getEmail') ? $renter->getEmail() : null;
        $customerPhone = method_exists($renter, 'getPhone') ? $renter->getPhone() : null;

        if ($status === 'accepted') {
            $actionType = BookingInfo::ACTION_TYPE_PICKUP;
            $template = 'admin/page/bookings/planning/welcome-notification.html.twig';
        } elseif ($status === 'rejected') {
            $actionType = 'rejected';
            $template = 'admin/page/bookings/planning/rejected-notification.html.twig';
        } else {
            $actionType = 'canceled';
            $template = 'admin/page/bookings/planning/canceled-notification.html.twig';
        }

        $templateParams = [
            'customerName' => $customerName,
            'reference'    => $booking->getReference(),
            'pickupDate'   => method_exists($booking, 'getPickupDate') ? $booking->getPickupDate() : null,
            'returnDate'   => method_exists($booking, 'getReturnDate') ? $booking->getReturnDate() : null,
        ];

        $context = [
            'booking'        => $booking,
            'actionType'     => $actionType,
            'customerPhone'  => $customerPhone,
            'customerEmail'  => $customerEmail,
            'template'       => $template,
            'templateParams' => $templateParams,
        ];

        if ($customerEmail) {
            $emailChannel = $this->notificationChannelResolver->resolve('email', 'planning');
            $emailChannel->send($context);
        }

        if ($customerPhone) {
            $whatsAppChannel = $this->notificationChannelResolver->resolve('whatsapp', 'planning');
            $whatsAppChannel->send($context);
        }
    }

    /**
     * Notification Supplier + RCFA lors d'allocation/désallocation de véhicule.
     */
    public function notifySupplierAndRcfaOnVehicleAssignment(
        BookingInfo $booking,
        Vehicle $vehicle,
        bool $isAllocated
    ): void {
        $supplier = $vehicle->getSupplier();
        if (!$supplier) {
            return;
        }

        $reference = $booking->getReference();
        $pickupDate = method_exists($booking, 'getPickupDate') ? $booking->getPickupDate() : null;
        $returnDate = method_exists($booking, 'getReturnDate') ? $booking->getReturnDate() : null;

        $vehicleModel = $vehicle->getLegacyModel()
            ? $vehicle->getLegacyModel()->getFullName()
            : ($vehicle->getModel() ?? 'N/A');

        $baseContext = [
            'reference'    => $reference,
            'pickupDate'   => $pickupDate,
            'returnDate'   => $returnDate,
            'vehicleNumber'=> $vehicle->getNumber() ?? 'N/A',
            'vehicleModel' => $vehicleModel,
            'isAllocated'  => $isAllocated,
        ];

        $supplierEmail = $supplier->getEmail();
        if ($supplierEmail) {
            $supplierContext = array_merge($baseContext, [
                'supplierName'  => $supplier->getName() ?? 'Supplier',
                'supplierEmail' => $supplierEmail,
            ]);

            $supplierChannel = $this->notificationChannelResolver
                ->resolve('email', 'planning_vehicle_supplier');
            $supplierChannel->send($supplierContext);
        }

        $businessLead = $vehicle->getBusinessLead();
        if ($businessLead && $businessLead->getEmail()) {
            $rcfaContext = array_merge($baseContext, [
                'rcfaEmail'    => $businessLead->getEmail(),
                'rcfaName'     => $businessLead->getName() ?? 'RCFA Team',
                'supplierName' => $supplier->getName() ?? 'Supplier',
            ]);

            $rcfaChannel = $this->notificationChannelResolver
                ->resolve('email', 'planning_vehicle_rcfa');
            $rcfaChannel->send($rcfaContext);
        }
    }

    /**
     * Notification des Representatives quand une réservation annulée leur était assignée.
     */
    public function notifyRepresentativesOnBookingCanceled(BookingInfo $bookingInfo): void
    {
        $reference = $bookingInfo->getReference();
        if (!$reference) {
            return;
        }

        $assignments = $this->jobAssignmentRepository->findBy(['bookingRef' => $reference]);
        if (!$assignments) {
            return;
        }

        $assignmentsByRep = [];

        foreach ($assignments as $assignment) {
            $rep = $assignment->getAssignedRep();
            if (!$rep || !$rep->getEmail()) {
                continue;
            }

            $repId = $rep->getId();
            if (!isset($assignmentsByRep[$repId])) {
                $assignmentsByRep[$repId] = [
                    'representative' => $rep,
                    'assignments'    => [],
                ];
            }

            $assignmentsByRep[$repId]['assignments'][] = $assignment;
        }

        foreach ($assignmentsByRep as $data) {
            $representative = $data['representative'];

            $context = [
                'repName'     => $representative->getName(),
                'repEmail'    => $representative->getEmail(),
                'booking'     => $bookingInfo,
                'assignments' => $data['assignments'],
                'reference'   => $reference,
            ];

            $channel = $this->notificationChannelResolver
                ->resolve('email', 'planning_rep_canceled');
            $channel->send($context);
        }
    }

    /**
     * Envoi manuel d'une notification client (email ou WhatsApp) depuis le planning.
     */
    public function notifyCustomerManual(
        BookingInfo $booking,
        string $actionType,
        string $channelName
    ): void {
        $renter = $booking->getRenter();
        if (!$renter) {
            return;
        }

        $customerName = $renter->getFullName();
        $customerPhone = $renter->getPhone();
        $customerEmail = $renter->getEmail();

        $template = $actionType === BookingInfo::ACTION_TYPE_PICKUP
            ? 'admin/page/bookings/planning/welcome-notification.html.twig'
            : 'admin/page/bookings/planning/return-reminder-notification.html.twig';

        $templateParams = [
            'customerName' => $customerName,
            'reference'    => $booking->getReference(),
            'pickupDate'   => method_exists($booking, 'getPickupDate') ? $booking->getPickupDate() : null,
            'returnDate'   => method_exists($booking, 'getReturnDate') ? $booking->getReturnDate() : null,
        ];

        $context = [
            'booking'        => $booking,
            'actionType'     => $actionType,
            'customerPhone'  => $customerPhone,
            'customerEmail'  => $customerEmail,
            'template'       => $template,
            'templateParams' => $templateParams,
        ];

        $channel = $this->notificationChannelResolver->resolve($channelName, 'planning');
        $channel->send($context);
    }
}

