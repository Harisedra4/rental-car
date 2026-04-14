<?php

namespace App\Service\Notification\Channel;

use App\Service\Notification\NotificationChannelInterface;
use Symfony\Bridge\Twig\Mime\TemplatedEmail;
use Symfony\Component\Mailer\MailerInterface;

class PlanningVehicleRcfaEmailChannel implements NotificationChannelInterface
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
        $rcfaEmail    = $context['rcfaEmail'] ?? null;
        $rcfaName     = $context['rcfaName'] ?? 'RCFA Team';
        $supplierName = $context['supplierName'] ?? 'Supplier';
        $vehicleNumber = $context['vehicleNumber'] ?? 'N/A';
        $vehicleModel  = $context['vehicleModel'] ?? 'N/A';
        $reference     = $context['reference'] ?? '';
        $pickupDate    = $context['pickupDate'] ?? null;
        $returnDate    = $context['returnDate'] ?? null;
        $isAllocated   = $context['isAllocated'] ?? true;

        if (!$rcfaEmail) {
            return;
        }

        $template = $isAllocated
            ? 'admin/page/bookings/planning/rcfa-vehicle-allocated-email.html.twig'
            : 'admin/page/bookings/planning/rcfa-vehicle-unallocated-email.html.twig';

        $subject = $isAllocated
            ? sprintf('Supplier Booking - Vehicle Allocated - Booking %s', $reference)
            : sprintf('Supplier Booking - Vehicle Unallocated - Booking %s', $reference);

        $templateParams = [
            'recipientName' => $rcfaName,
            'supplierName'  => $supplierName,
            'reference'     => $reference,
            'vehicleNumber' => $vehicleNumber,
            'vehicleModel'  => $vehicleModel,
            'pickupDate'    => $pickupDate,
            'returnDate'    => $returnDate,
        ];

        $email = (new TemplatedEmail())
            ->from($this->fromAddress)
            ->to($rcfaEmail)
            ->subject($subject)
            ->htmlTemplate($template)
            ->context($templateParams);

        $this->mailer->send($email);
    }

    public function supports(string $channelName, string $notificationType): bool
    {
        return $channelName === 'email' && $notificationType === 'planning_vehicle_rcfa';
    }
}

