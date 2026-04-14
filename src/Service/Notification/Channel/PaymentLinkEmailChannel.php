<?php

namespace App\Service\Notification\Channel;

use App\Service\Notification\NotificationChannelInterface;
use Symfony\Bridge\Twig\Mime\TemplatedEmail;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;

class PaymentLinkEmailChannel implements NotificationChannelInterface
{
    private $mailer;
    private $urlGenerator;
    private $fromAddress;

    public function __construct(
        MailerInterface $mailer,
        UrlGeneratorInterface $urlGenerator,
        string $fromAddress
    ) {
        $this->mailer = $mailer;
        $this->urlGenerator = $urlGenerator;
        $this->fromAddress = $fromAddress;
    }

    public function send(array $context): void
    {
        $paymentLink = $context['paymentLink'];
        $customerEmail = $context['customerEmail'];
        $customerName = $context['customerName'];
        $paymentUrl = $this->urlGenerator->generate('public_payment_link', ['uuid' => $paymentLink->getUuid()], UrlGeneratorInterface::ABSOLUTE_URL);

        $email = (new TemplatedEmail())
            ->from($this->fromAddress)
            ->to($customerEmail)
            ->subject('Payment Notification - Booking Reference: ' . $paymentLink->getBookingRef())
            ->htmlTemplate('admin/page/payment_link/email_template.html.twig')
            ->context([
                'customerName' => $customerName,
                'bookingRef' => $paymentLink->getBookingRef(),
                'invoiceNumber' => $paymentLink->getInvoiceNumber(),
                'paymentUrl' => $paymentUrl,
                'paymentLink' => $paymentLink
            ]);

        $this->mailer->send($email);
    }

    public function supports(string $channelName, string $notificationType): bool
    {
        return $channelName === 'email' && $notificationType === 'payment_link';
    }
}
