<?php

namespace App\Service\Notification\Channel;

use App\Service\Notification\NotificationChannelInterface;
use Symfony\Bridge\Twig\Mime\TemplatedEmail;
use Symfony\Component\Mailer\MailerInterface;

class BookingEditDateChangeClientEmailChannel implements NotificationChannelInterface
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
        $customerEmail = $context['customerEmail'] ?? null;
        if (!$customerEmail) {
            return;
        }

        $isAfterCheckout = $context['isAfterCheckout'] ?? false;
        $template = $isAfterCheckout
            ? 'admin/page/bookings/edit/return-date-updated-after-checkout-email.html.twig'
            : 'admin/page/bookings/edit/dates-updated-email.html.twig';

        $templateParams = [
            'customerName'   => $context['customerName'] ?? '',
            'reference'      => $context['reference'] ?? '',
            'oldPickupDate'  => $context['oldPickupDate'] ?? null,
            'oldReturnDate'  => $context['oldReturnDate'] ?? null,
            'newPickupDate'  => $context['newPickupDate'] ?? null,
            'newReturnDate'  => $context['newReturnDate'] ?? null,
        ];

        $email = (new TemplatedEmail())
            ->from($this->fromAddress)
            ->to($customerEmail)
            ->subject(sprintf('Booking %s - dates updated', $context['reference'] ?? ''))
            ->htmlTemplate($template)
            ->context($templateParams);

        $this->mailer->send($email);
    }

    public function supports(string $channelName, string $notificationType): bool
    {
        return $channelName === 'email' && $notificationType === 'booking_edit_date_change_client';
    }
}
