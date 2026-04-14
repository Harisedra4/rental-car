<?php

namespace App\Service\Notification\Channel;

use App\Service\Notification\NotificationChannelInterface;
use Symfony\Bridge\Twig\Mime\TemplatedEmail;
use Symfony\Component\Mailer\MailerInterface;

/**
 * Email notification channel for booking date changes - sends to renter
 */
class DateChangeEmailChannel implements NotificationChannelInterface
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
        $customerEmail = $context['customerEmail'];
        $customerName = $context['customerName'];
        $reference = $context['reference'];
        $oldDate = $context['oldDate'];
        $newDate = $context['newDate'];
        $pickupDate = $context['pickupDate'] ?? null;
        $returnDate = $context['returnDate'] ?? null;
        $pickupLocation = $context['pickupLocation'] ?? null;
        $returnLocation = $context['returnLocation'] ?? null;

        $subject = $changeType === 'pickup'
            ? sprintf('Pickup Date Changed - Booking %s', $reference)
            : sprintf('Return Date Changed - Booking %s', $reference);

        $templateParams = [
            'customerName' => $customerName,
            'reference' => $reference,
            'changeType' => $changeType,
            'oldDate' => $oldDate,
            'newDate' => $newDate,
            'pickupDate' => $pickupDate,
            'returnDate' => $returnDate,
            'pickupLocation' => $pickupLocation,
            'returnLocation' => $returnLocation,
        ];

        $email = (new TemplatedEmail())
            ->from($this->fromAddress)
            ->to($customerEmail)
            ->subject($subject)
            ->htmlTemplate('admin/page/bookings/planning/date-change-notification.html.twig')
            ->context($templateParams);

        $this->mailer->send($email);
    }

    public function supports(string $channelName, string $notificationType): bool
    {
        return $channelName === 'email' && $notificationType === 'date_change';
    }
}
