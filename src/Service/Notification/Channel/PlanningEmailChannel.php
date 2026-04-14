<?php

namespace App\Service\Notification\Channel;

use App\Model\Booking\BookingInfo;
use App\Service\Notification\NotificationChannelInterface;
use Symfony\Bridge\Twig\Mime\TemplatedEmail;
use Symfony\Component\Mailer\MailerInterface;

class PlanningEmailChannel implements NotificationChannelInterface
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
        $actionType = $context['actionType'];
        $customerEmail = $context['customerEmail'];
        $template = $context['template'];
        $templateParams = $context['templateParams'];

        if ($actionType === BookingInfo::ACTION_TYPE_PICKUP) {
            $emailSubject = 'Booking confirmation';
        } elseif ($actionType === BookingInfo::ACTION_TYPE_RETURN) {
            $emailSubject = 'Vehicle return reminder';
        } elseif ($actionType === 'rejected' || $actionType === 'canceled') {
            $emailSubject = 'Booking update';
        } else {
            $emailSubject = 'Booking notification';
        }

        $email = (new TemplatedEmail())
            ->from($this->fromAddress)
            ->to($customerEmail)
            ->subject($emailSubject)
            ->htmlTemplate($template)
            ->context($templateParams);

        $this->mailer->send($email);
    }

    public function supports(string $channelName, string $notificationType): bool
    {
        return $channelName === 'email' && $notificationType === 'planning';
    }
}
