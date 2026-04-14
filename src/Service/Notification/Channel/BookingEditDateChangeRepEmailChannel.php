<?php

namespace App\Service\Notification\Channel;

use App\Service\Notification\NotificationChannelInterface;
use Symfony\Bridge\Twig\Mime\TemplatedEmail;
use Symfony\Component\Mailer\MailerInterface;

class BookingEditDateChangeRepEmailChannel implements NotificationChannelInterface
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
        $repEmail = $context['repEmail'] ?? null;
        if (!$repEmail) {
            return;
        }

        $templateParams = [
            'repName'       => $context['repName'] ?? '',
            'reference'     => $context['reference'] ?? '',
            'oldPickupDate' => $context['oldPickupDate'] ?? null,
            'oldReturnDate' => $context['oldReturnDate'] ?? null,
            'newPickupDate' => $context['newPickupDate'] ?? null,
            'newReturnDate' => $context['newReturnDate'] ?? null,
            'booking'       => $context['booking'] ?? null,
            'assignments'   => $context['assignments'] ?? [],
            'isAfterCheckout' => $context['isAfterCheckout'] ?? false,
        ];

        $email = (new TemplatedEmail())
            ->from($this->fromAddress)
            ->to($repEmail)
            ->subject(sprintf('Booking %s - dates updated', $context['reference'] ?? ''))
            ->htmlTemplate('admin/page/bookings/edit/rep-booking-dates-updated-notification.html.twig')
            ->context($templateParams);

        $this->mailer->send($email);
    }

    public function supports(string $channelName, string $notificationType): bool
    {
        return $channelName === 'email' && $notificationType === 'booking_edit_date_change_rep';
    }
}
