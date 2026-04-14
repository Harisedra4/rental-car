<?php

namespace App\Service\Notification;

use App\Model\Booking\BookingInfo;
use App\Repository\JobAssignmentRepository;

/**
 * Orchestrates all notifications when booking dates are updated from the admin booking edit (legacy flow).
 * Notifies: client (email + WhatsApp), supplier, RCFA, and assigned representative(s).
 */
class BookingEditDateChangeNotificationService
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
     * Send all notifications for a booking date change (edit action).
     *
     * @param BookingInfo $bookingInfo
     * @param \DateTimeInterface $oldPickupDate
     * @param \DateTimeInterface $oldReturnDate
     * @param \DateTimeInterface $newPickupDate
     * @param \DateTimeInterface $newReturnDate
     * @param bool $isAfterCheckout
     * @param bool $notifyClient Si false, n'envoie pas email/WhatsApp client (ex. rappel instantané déjà envoyé)
     */
    public function notifyDateChange(
        BookingInfo $bookingInfo,
        \DateTimeInterface $oldPickupDate,
        \DateTimeInterface $oldReturnDate,
        \DateTimeInterface $newPickupDate,
        \DateTimeInterface $newReturnDate,
        bool $isAfterCheckout,
        bool $notifyClient = true
    ): void {
        $renter = $bookingInfo->getRenter();
        if (!$renter) {
            return;
        }

        $reference = $bookingInfo->getReference();
        $baseContext = [
            'reference'         => $reference,
            'customerName'      => $renter->getFullName(),
            'oldPickupDate'     => $oldPickupDate,
            'oldReturnDate'     => $oldReturnDate,
            'newPickupDate'     => $newPickupDate,
            'newReturnDate'     => $newReturnDate,
            'isAfterCheckout'   => $isAfterCheckout,
        ];

        if ($notifyClient) {
            // Client email
            $customerEmail = method_exists($renter, 'getEmail') ? $renter->getEmail() : null;
            if ($customerEmail) {
                $clientEmailChannel = $this->notificationChannelResolver
                    ->resolve('email', 'booking_edit_date_change_client');
                $clientEmailChannel->send(array_merge($baseContext, ['customerEmail' => $customerEmail]));
            }

            // Client WhatsApp
            $customerPhone = method_exists($renter, 'getPhone') ? $renter->getPhone() : null;
            if ($customerPhone) {
                $clientWhatsAppChannel = $this->notificationChannelResolver
                    ->resolve('whatsapp', 'booking_edit_date_change_client');
                $clientWhatsAppChannel->send(array_merge($baseContext, ['customerPhone' => $customerPhone]));
            }
        }

        // Supplier + RCFA if vehicle assigned
        $vehicle = $bookingInfo->getVehicle();
        if ($vehicle && $vehicle->getSupplier()) {
            $supplier = $vehicle->getSupplier();
            $supplierName = $supplier->getName() ?? 'Supplier';
            $vehicleNumber = $vehicle->getNumber() ?? 'N/A';
            $vehicleModel = $vehicle->getLegacyModel()
                ? $vehicle->getLegacyModel()->getFullName()
                : ($vehicle->getModel() ?? 'N/A');

            $vehicleContext = array_merge($baseContext, [
                'supplierName'  => $supplierName,
                'vehicleNumber' => $vehicleNumber,
                'vehicleModel'  => $vehicleModel,
            ]);

            if ($supplier->getEmail()) {
                $supplierChannel = $this->notificationChannelResolver
                    ->resolve('email', 'booking_edit_date_change_supplier');
                $supplierChannel->send(array_merge($vehicleContext, ['supplierEmail' => $supplier->getEmail()]));
            }

            $businessLead = $vehicle->getBusinessLead();
            if ($businessLead && $businessLead->getEmail()) {
                $rcfaChannel = $this->notificationChannelResolver
                    ->resolve('email', 'booking_edit_date_change_rcfa');
                $rcfaChannel->send(array_merge($vehicleContext, [
                    'rcfaEmail' => $businessLead->getEmail(),
                    'rcfaName'  => $businessLead->getName() ?? 'RCFA Team',
                ]));
            }
        }

        // Representatives assigned to this booking
        $this->notifyRepresentatives(
            $bookingInfo,
            $oldPickupDate,
            $oldReturnDate,
            $newPickupDate,
            $newReturnDate,
            $isAfterCheckout
        );
    }

    private function notifyRepresentatives(
        BookingInfo $bookingInfo,
        \DateTimeInterface $oldPickupDate,
        \DateTimeInterface $oldReturnDate,
        \DateTimeInterface $newPickupDate,
        \DateTimeInterface $newReturnDate,
        bool $isAfterCheckout
    ): void {
        $reference = $bookingInfo->getReference();
        if (!$reference) {
            return;
        }

        $assignments = $this->jobAssignmentRepository->findBy(['bookingRef' => $reference]);
        if (!$assignments) {
            return;
        }

        $byRep = [];
        foreach ($assignments as $assignment) {
            $rep = $assignment->getAssignedRep();
            if (!$rep || !$rep->getEmail()) {
                continue;
            }
            $id = $rep->getId();
            if (!isset($byRep[$id])) {
                $byRep[$id] = ['representative' => $rep, 'assignments' => []];
            }
            $byRep[$id]['assignments'][] = $assignment;
        }

        $repChannel = $this->notificationChannelResolver->resolve('email', 'booking_edit_date_change_rep');

        foreach ($byRep as $data) {
            $rep = $data['representative'];
            $repChannel->send([
                'repName'         => $rep->getName(),
                'repEmail'        => $rep->getEmail(),
                'booking'         => $bookingInfo,
                'assignments'     => $data['assignments'],
                'reference'       => $reference,
                'oldPickupDate'   => $oldPickupDate,
                'oldReturnDate'   => $oldReturnDate,
                'newPickupDate'   => $newPickupDate,
                'newReturnDate'   => $newReturnDate,
                'isAfterCheckout' => $isAfterCheckout,
            ]);
        }
    }
}
