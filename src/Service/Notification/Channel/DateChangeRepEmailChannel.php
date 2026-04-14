<?php

namespace App\Service\Notification\Channel;

use App\Service\Notification\NotificationChannelInterface;
use Symfony\Bridge\Twig\Mime\TemplatedEmail;
use Symfony\Component\Mailer\MailerInterface;

/**
 * Email notification channel for booking date changes - sends to representatives.
 */
class DateChangeRepEmailChannel implements NotificationChannelInterface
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
        $repEmail = $context['repEmail'] ?? null;
        if (!$repEmail) {
            return;
        }

        $changeType = $context['changeType'] ?? 'pickup';
        $reference  = $context['reference'] ?? '';
        $repName    = $context['repName'] ?? '';

        $subject = $changeType === 'pickup'
            ? sprintf('Pickup Date Changed - Booking %s', $reference)
            : sprintf('Return Date Changed - Booking %s', $reference);

        $templateParams = [
            'repName'    => $repName,
            'reference'  => $reference,
            'changeType' => $changeType,
            'oldDate'    => $context['oldDate'] ?? null,
            'newDate'    => $context['newDate'] ?? null,
            'pickupDate' => $context['pickupDate'] ?? null,
            'returnDate' => $context['returnDate'] ?? null,
            'booking'    => $context['booking'] ?? null,
            'assignments'=> $context['assignments'] ?? [],
        ];

        $email = (new TemplatedEmail())
            ->from($this->fromAddress)
            ->to($repEmail)
            ->subject($subject)
            ->htmlTemplate('admin/page/bookings/planning/rep-date-change-notification.html.twig')
            ->context($templateParams);

        $this->mailer->send($email);
    }

    public function supports(string $channelName, string $notificationType): bool
    {
        return $channelName === 'email' && $notificationType === 'date_change_rep';
    }
}

