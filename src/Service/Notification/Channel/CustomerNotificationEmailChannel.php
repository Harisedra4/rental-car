<?php

namespace App\Service\Notification\Channel;

use App\Service\Notification\NotificationChannelInterface;
use Symfony\Bridge\Twig\Mime\TemplatedEmail;
use Symfony\Component\Mailer\MailerInterface;

class CustomerNotificationEmailChannel implements NotificationChannelInterface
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
        $booking = $context['booking'];
        $customerName = $context['customerName'];
        $customerEmail = $context['customerEmail'];
        $notificationType = $context['notificationType'] ?? 'checkout';

        // Determine template and subject based on notification type
        if ($notificationType === 'checkin') {
            $template = 'admin/page/bookings/planning/customer_checkin_notification.html.twig';
            $subject = 'Vehicle Check-In Reminder - ' . $booking->getReference();
            $dateKey = 'checkinDate';
        } else {
            $template = 'admin/page/bookings/planning/customer_checkout_notification.html.twig';
            $subject = 'Vehicle Checkout Reminder - ' . $booking->getReference();
            $dateKey = 'checkoutDate';
        }

        $templateParams = [
            'customerName' => $customerName,
            $dateKey => $booking->getDate() ? $booking->getDate()->format('d/m/Y H:i') : 'N/A',
            'booking' => $booking,
        ];

        $email = (new TemplatedEmail())
            ->from($this->fromAddress)
            ->to($customerEmail)
            ->subject($subject)
            ->htmlTemplate($template)
            ->context($templateParams);

        $this->mailer->send($email);
    }

    public function supports(string $channelName, string $notificationType): bool
    {
        return $channelName === 'email' && in_array($notificationType, ['customer_checkout', 'customer_checkin']);
    }
}