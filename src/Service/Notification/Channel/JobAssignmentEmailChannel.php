<?php

namespace App\Service\Notification\Channel;

use App\Service\Notification\NotificationChannelInterface;
use Symfony\Bridge\Twig\Mime\TemplatedEmail;
use Symfony\Component\Mailer\MailerInterface;

class JobAssignmentEmailChannel implements NotificationChannelInterface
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
        $representative = $context['representative'];
        $repName = $representative->getName();
        $repEmail = $representative->getEmail();
        $assignmentDate = $context['assignmentDate'];
        $bookings = $context['bookings'];
        $assignments = $context['assignments'];

        // Send email
        $template = 'admin/page/bookings/planning/job_assignment_notification.html.twig';
        $templateParams = [
            'repName' => $repName,
            'assignmentDate' => $assignmentDate,
            'bookings' => $bookings,
            'assignments' => $assignments,
        ];

        $email = (new TemplatedEmail())
            ->from($this->fromAddress)
            ->to($repEmail)
            ->subject('Job Assignment Notification')
            ->htmlTemplate($template)
            ->context($templateParams);

        $this->mailer->send($email);
    }

    public function supports(string $channelName, string $notificationType): bool
    {
        return $channelName === 'email' && $notificationType === 'job_assignment';
    }
}
