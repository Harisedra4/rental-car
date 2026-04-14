<?php

namespace App\Service\Notification\Channel;

use App\Model\Booking\BookingInfo;
use App\Service\Notification\NotificationChannelInterface;
use Symfony\Bridge\Twig\Mime\TemplatedEmail;
use Symfony\Component\Mailer\MailerInterface;

class ReturnReminderEmailChannel implements NotificationChannelInterface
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
        /** @var BookingInfo $booking */
        $booking = $context['booking'];
        $customerEmail = $context['customerEmail'];
        $customerName = $context['customerName'] ?? null;

        $email = (new TemplatedEmail())
            ->from($this->fromAddress)
            ->to($customerEmail)
            ->subject('Vehicle Return Reminder - ' . $booking->getReference())
            ->htmlTemplate('admin/page/bookings/reminders/return_reminder_email.html.twig')
            ->context([
                'customerName' => $customerName,
                'booking' => $booking,
            ]);

        $this->mailer->send($email);
    }

    public function supports(string $channelName, string $notificationType): bool
    {
        return $channelName === 'email' && $notificationType === 'return_reminder';
    }
}

