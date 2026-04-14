<?php

namespace App\Service\Notification\Channel;

use App\Service\Notification\NotificationChannelInterface;
use Symfony\Bridge\Twig\Mime\TemplatedEmail;
use Symfony\Component\Mailer\MailerInterface;

/**
 * Email notification channel for booking date changes - sends to supplier
 */
class DateChangeSupplierEmailChannel implements NotificationChannelInterface
{
    private $mailer;
    private $fromAddress;

    public function __construct(
        MailerInterface $mailer,
        string $fromAddress
    ) {
        $this->mailer = $mailer;
        $this->fromAddress = $fromAddress;
    }

    public function send(array $context): void
    {
        $changeType = $context['changeType'];
        $supplierEmail = $context['supplierEmail'];
        $supplierName = $context['supplierName'];
        $reference = $context['reference'];
        $oldDate = $context['oldDate'];
        $newDate = $context['newDate'];
        $vehicleNumber = $context['vehicleNumber'];
        $vehicleModel = $context['vehicleModel'];
        $pickupDate = $context['pickupDate'] ?? null;
        $returnDate = $context['returnDate'] ?? null;

        $subject = $changeType === 'pickup'
            ? sprintf('Pickup Date Changed - Booking %s', $reference)
            : sprintf('Return Date Changed - Booking %s', $reference);

        $templateParams = [
            'supplierName' => $supplierName,
            'reference' => $reference,
            'changeType' => $changeType,
            'oldDate' => $oldDate,
            'newDate' => $newDate,
            'vehicleNumber' => $vehicleNumber,
            'vehicleModel' => $vehicleModel,
            'pickupDate' => $pickupDate,
            'returnDate' => $returnDate,
        ];

        $email = (new TemplatedEmail())
            ->from($this->fromAddress)
            ->to($supplierEmail)
            ->subject($subject)
            ->htmlTemplate('admin/page/bookings/planning/supplier-date-change-notification.html.twig')
            ->context($templateParams);

        $this->mailer->send($email);
    }

    public function supports(string $channelName, string $notificationType): bool
    {
        return $channelName === 'email' && $notificationType === 'date_change_supplier';
    }
}
