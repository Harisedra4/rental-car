<?php

namespace App\Service\Notification\Channel;

use App\Service\Notification\NotificationChannelInterface;
use Symfony\Bridge\Twig\Mime\TemplatedEmail;
use Symfony\Component\Mailer\MailerInterface;

class PlanningRepCanceledEmailChannel implements NotificationChannelInterface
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
        $repEmail    = $context['repEmail'] ?? null;
        $repName     = $context['repName'] ?? '';
        $booking     = $context['booking'] ?? null;
        $assignments = $context['assignments'] ?? [];
        $reference   = $context['reference'] ?? ($booking ? $booking->getReference() : '');

        if (!$repEmail || !$booking) {
            return;
        }

        $subject = sprintf('Booking Canceled - Job Assignment Update - %s', $reference);

        $templateParams = [
            'repName'     => $repName,
            'booking'     => $booking,
            'assignments' => $assignments,
        ];

        $email = (new TemplatedEmail())
            ->from($this->fromAddress)
            ->to($repEmail)
            ->subject($subject)
            ->htmlTemplate('admin/page/bookings/planning/rep-booking-canceled-notification.html.twig')
            ->context($templateParams);

        $this->mailer->send($email);
    }

    public function supports(string $channelName, string $notificationType): bool
    {
        return $channelName === 'email' && $notificationType === 'planning_rep_canceled';
    }
}

