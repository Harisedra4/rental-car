<?php

namespace App\Service\Notification\Channel;

use App\Constant\WhatsappNotificationTemplate as WhatsappTemplateNames;
use App\Service\Notification\NotificationChannelInterface;
use App\Service\WhatsApp\WhatsAppService;

class JobAssignmentWhatsAppChannel implements NotificationChannelInterface
{
    private $whatsappService;

    public function __construct(WhatsAppService $whatsappService)
    {
        $this->whatsappService = $whatsappService;
    }

    public function send(array $context): void
    {
        $repPhone = $context['representative']->getPhone();
        $repName = $context['representative']->getName();
        $assignmentDate = $context['assignmentDate'];
        $bookings = $context['bookings'];
        $assignments = $context['assignments'];

        // Prepare template data
        $templateData = [
            'repName' => $repName,
            'assignmentDate' => $assignmentDate,
            'bookingsCount' => count($bookings),
        ];

        // Custom renderer for bookingsList
        $customRenderer = function($content, $data) use ($bookings) {
            $bookingsList = '';
            foreach ($bookings as $index => $booking) {
                $customerName = (string) $booking->getRenter() ?? 'N/A';
                $date = $booking->getDate() ? $booking->getDate()->format('d/m/Y H:i') : 'N/A';
                $bookingsList .= ($index + 1) . ". " . $booking->getReference() . " - " . $customerName . " - " . $date . " - " . ucfirst($booking->getActionType()) . "\n";
            }
            $data['bookingsList'] = trim($bookingsList);

            // Replace all placeholders
            foreach ($data as $key => $value) {
                $content = str_replace('{' . $key . '}', (string)$value, $content);
            }
            return $content;
        };

        // Send notification using WhatsApp service
        $this->whatsappService->sendNotificationWithTemplate(
            $repPhone,
            WhatsappTemplateNames::JOB_ASSIGNMENT_NOTIFICATION,
            $templateData,
            'admin/page/bookings/planning/job_assignment_notification.html.twig',
            [
                'repName' => $repName,
                'assignmentDate' => $assignmentDate,
                'bookings' => $bookings,
                'assignments' => $assignments,
            ],
            $customRenderer
        );
    }

    public function supports(string $channelName, string $notificationType): bool
    {
        return $channelName === 'whatsapp' && $notificationType === 'job_assignment';
    }
}
