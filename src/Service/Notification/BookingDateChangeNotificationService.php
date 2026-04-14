<?php

namespace App\Service\Notification;

use App\Entity\Booking\ManualBooking;
use App\Entity\Vehicle\Vehicle;
use App\Model\Booking\ManualBookingInfo;
use App\Repository\JobAssignmentRepository;
use App\Repository\Vehicle\VehicleOccupationRepository;
use Psr\Log\LoggerInterface;

/**
 * Service responsible for orchestrating all notifications related to booking date changes.
 * 
 * This service follows the Single Responsibility Principle by focusing only on
 * coordinating date change notifications across different channels and recipients.
 */
class BookingDateChangeNotificationService
{
    private $notificationChannelResolver;
    private $vehicleOccupationRepository;
    private $logger;
    private $jobAssignmentRepository;

    public function __construct(
        NotificationChannelResolver $notificationChannelResolver,
        VehicleOccupationRepository $vehicleOccupationRepository,
        JobAssignmentRepository $jobAssignmentRepository,
        LoggerInterface $logger
    ) {
        $this->notificationChannelResolver = $notificationChannelResolver;
        $this->vehicleOccupationRepository = $vehicleOccupationRepository;
        $this->jobAssignmentRepository = $jobAssignmentRepository;
        $this->logger = $logger;
    }

    /**
     * Send all notifications for a date change (pickup or return)
     *
     * @param ManualBooking $booking The booking that was changed
     * @param string $changeType 'pickup' or 'return'
     * @param \DateTimeInterface $oldDate The previous date
     * @param \DateTimeInterface $newDate The new date
     * @param bool $skipRenterClient Si true (ex. rappel pickup/return instantané déjà envoyé), ne pas notifier le locataire
     */
    public function notifyDateChange(
        ManualBooking $booking,
        string $changeType,
        \DateTimeInterface $oldDate,
        \DateTimeInterface $newDate,
        bool $skipRenterClient = false
    ): void {
        if (!$skipRenterClient) {
            $this->notifyRenter($booking, $changeType, $oldDate, $newDate);
        }

        // If a vehicle is assigned, notify supplier and RCFA
        $vehicle = $this->getAssignedVehicle($booking);
        if ($vehicle) {
            $this->notifyVehicleStakeholders($booking, $vehicle, $changeType, $oldDate, $newDate);
        }

        // Notify representatives assigned to this booking
        $this->notifyRepresentatives($booking, $changeType, $oldDate, $newDate);
    }

    /**
     * Get the vehicle assigned to this booking
     */
    private function getAssignedVehicle(ManualBooking $booking): ?Vehicle
    {
        $vehicleOccupation = $this->vehicleOccupationRepository->findOneBy([
            'bookingReference' => $booking->getReference()
        ]);

        return $vehicleOccupation ? $vehicleOccupation->getVehicle() : null;
    }

    /**
     * Send notifications to the renter (WhatsApp + Email)
     */
    private function notifyRenter(
        ManualBooking $booking,
        string $changeType,
        \DateTimeInterface $oldDate,
        \DateTimeInterface $newDate
    ): void {
        $renter = $booking->getRenter();
        if (!$renter) {
            return;
        }

        $bookingInfo = new ManualBookingInfo($booking);
        $baseContext = [
            'booking' => $bookingInfo,
            'reference' => $booking->getReference(),
            'changeType' => $changeType,
            'oldDate' => $oldDate,
            'newDate' => $newDate,
            'pickupDate' => $booking->getPickupDate(),
            'returnDate' => $booking->getReturnDate(),
            'pickupLocation' => $booking->getPickupLocation(),
            'returnLocation' => $booking->getReturnLocation(),
            'customerName' => $renter->getFullName(),
        ];

        // Send WhatsApp notification
        $phone = $renter->getPhone();
        if ($phone) {
            $this->sendNotification('whatsapp', 'date_change', array_merge($baseContext, [
                'customerPhone' => $phone,
            ]), 'renter WhatsApp');
        }

        // Send Email notification
        $email = $renter->getEmail();
        if ($email) {
            $this->sendNotification('email', 'date_change', array_merge($baseContext, [
                'customerEmail' => $email,
            ]), 'renter email');
        }
    }

    /**
     * Send notifications to vehicle stakeholders (Supplier + RCFA)
     */
    private function notifyVehicleStakeholders(
        ManualBooking $booking,
        Vehicle $vehicle,
        string $changeType,
        \DateTimeInterface $oldDate,
        \DateTimeInterface $newDate
    ): void {
        $supplier = $vehicle->getSupplier();
        if (!$supplier) {
            return;
        }

        $supplierName = $supplier->getName() ?? 'Supplier';
        $vehicleNumber = $vehicle->getNumber() ?? 'N/A';
        $vehicleModel = $vehicle->getLegacyModel()
            ? $vehicle->getLegacyModel()->getFullName()
            : ($vehicle->getModel() ?? 'N/A');

        $baseContext = [
            'reference' => $booking->getReference(),
            'changeType' => $changeType,
            'oldDate' => $oldDate,
            'newDate' => $newDate,
            'pickupDate' => $booking->getPickupDate(),
            'returnDate' => $booking->getReturnDate(),
            'supplierName' => $supplierName,
            'vehicleNumber' => $vehicleNumber,
            'vehicleModel' => $vehicleModel,
        ];

        // Send to Supplier
        $supplierEmail = $supplier->getEmail();
        if ($supplierEmail) {
            $this->sendNotification('email', 'date_change_supplier', array_merge($baseContext, [
                'supplierEmail' => $supplierEmail,
            ]), 'supplier email');
        }

        // Send to RCFA (Business Lead)
        $businessLead = $vehicle->getBusinessLead();
        if ($businessLead && $businessLead->getEmail()) {
            $this->sendNotification('email', 'date_change_rcfa', array_merge($baseContext, [
                'rcfaEmail' => $businessLead->getEmail(),
                'rcfaName' => $businessLead->getName() ?? 'RCFA Team',
            ]), 'RCFA email');
        }
    }

     /**
     * Send notifications to representatives assigned to this booking (email only).
     */
    private function notifyRepresentatives(
        ManualBooking $booking,
        string $changeType,
        \DateTimeInterface $oldDate,
        \DateTimeInterface $newDate
    ): void {
        $reference = $booking->getReference();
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
                $byRep[$id] = [
                    'representative' => $rep,
                    'assignments' => [],
                ];
            }
            $byRep[$id]['assignments'][] = $assignment;
        }

        if (!$byRep) {
            return;
        }

        $bookingInfo = new ManualBookingInfo($booking);

        foreach ($byRep as $data) {
            $rep = $data['representative'];

            $context = [
                'repName'       => $rep->getName(),
                'repEmail'      => $rep->getEmail(),
                'reference'     => $reference,
                'changeType'    => $changeType,
                'oldDate'       => $oldDate,
                'newDate'       => $newDate,
                'pickupDate'    => $booking->getPickupDate(),
                'returnDate'    => $booking->getReturnDate(),
                'booking'       => $bookingInfo,
                'assignments'   => $data['assignments'],
            ];

            $this->sendNotification('email', 'date_change_rep', $context, 'representative email');
        }
    }

    /**
     * Send a notification through a specific channel with error handling
     */
    private function sendNotification(
        string $channelName,
        string $notificationType,
        array $context,
        string $recipientDescription
    ): void {
        try {
            $channel = $this->notificationChannelResolver->resolve($channelName, $notificationType);
            $channel->send($context);

            $this->logger->info(sprintf(
                'Date change notification sent to %s for booking %s',
                $recipientDescription,
                $context['reference']
            ));
        } catch (\Exception $e) {
            $this->logger->error(sprintf(
                'Failed to send date change notification to %s for booking %s: %s',
                $recipientDescription,
                $context['reference'],
                $e->getMessage()
            ));
        }
    }
}
