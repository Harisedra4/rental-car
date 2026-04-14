<?php

namespace App\Service\Notification\Channel;

use App\Service\Notification\NotificationChannelInterface;
use Symfony\Bridge\Twig\Mime\TemplatedEmail;
use Symfony\Component\Mailer\MailerInterface;

class PlanningVehicleSupplierEmailChannel implements NotificationChannelInterface
{
    private $mailer;
    private $fromAddress;

    public function __construct(MailerInterface $mailer, string $fromAddress)
    {
        $this->mailer = $mailer;
        $this->fromAddress = $fromAddress;
    }

    public function send(array $context): void
    {
        $supplierEmail  = $context['supplierEmail'] ?? null;
        $supplierName   = $context['supplierName'] ?? 'Supplier';
        $vehicleNumber  = $context['vehicleNumber'] ?? 'N/A';
        $vehicleModel   = $context['vehicleModel'] ?? 'N/A';
        $reference      = $context['reference'] ?? '';
        $pickupDate     = $context['pickupDate'] ?? null;
        $returnDate     = $context['returnDate'] ?? null;
        $isAllocated    = $context['isAllocated'] ?? true;

        if (!$supplierEmail) {
            return;
        }

        $template = $isAllocated
            ? 'admin/page/bookings/planning/supplier-vehicle-allocated-email.html.twig'
            : 'admin/page/bookings/planning/supplier-vehicle-unallocated-email.html.twig';

        $subject = $isAllocated
            ? sprintf('Vehicle Allocated - Booking %s', $reference)
            : sprintf('Vehicle Unallocated - Booking %s', $reference);

        $templateParams = [
            'supplierName'  => $supplierName,
            'vehicleNumber' => $vehicleNumber,
            'vehicleModel'  => $vehicleModel,
            'reference'     => $reference,
            'pickupDate'    => $pickupDate,
            'returnDate'    => $returnDate,
        ];

        $email = (new TemplatedEmail())
            ->from($this->fromAddress)
            ->to($supplierEmail)
            ->subject($subject)
            ->htmlTemplate($template)
            ->context($templateParams);

        $this->mailer->send($email);
    }

    public function supports(string $channelName, string $notificationType): bool
    {
        return $channelName === 'email' && $notificationType === 'planning_vehicle_supplier';
    }
}

