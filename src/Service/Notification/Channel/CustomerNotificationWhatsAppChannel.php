<?php

namespace App\Service\Notification\Channel;

use App\Constant\WhatsappNotificationTemplate as WhatsappTemplateNames;
use App\Service\Notification\NotificationChannelInterface;
use App\Service\WhatsApp\WhatsAppService;

class CustomerNotificationWhatsAppChannel implements NotificationChannelInterface
{
    private $whatsappService;

    public function __construct(WhatsAppService $whatsappService)
    {
        $this->whatsappService = $whatsappService;
    }

    public function send(array $context): void
    {
        $booking = $context['booking'];
        $customerName = $context['customerName'];
        $customerPhone = $context['customerPhone'];
        $notificationType = $context['notificationType'] ?? 'checkout';

        // Determine template and data based on notification type
        if ($notificationType === 'checkin') {
            $template = 'admin/page/bookings/planning/customer_checkin_notification.html.twig';
            $whatsappTemplate = WhatsappTemplateNames::RETURN_REMINDER_NOTIFICATION;
            $dateKey = 'checkinDate';
            $message = "Vehicle Check-In Reminder";
        } else {
            $template = 'admin/page/bookings/planning/customer_checkout_notification.html.twig';
            $whatsappTemplate = WhatsappTemplateNames::WELCOME_NOTIFICATION;
            $dateKey = 'checkoutDate';
            $message = "Vehicle Checkout Reminder";
        }

        $templateData = [
            'customerName' => $customerName,
            'bookingReference' => $booking->getReference(),
            'date' => $booking->getDate() ? $booking->getDate()->format('d/m/Y H:i') : 'N/A',
        ];

        // Custom renderer for message content
        $customRenderer = function($content, $data) use ($booking, $customerName, $notificationType) {
            $vehicleNum = $booking->getVehicle() ? $booking->getVehicle()->getNumber() : 'N/A';
            $location = $booking->getLocation() ?? 'N/A';
            $date = $booking->getDate() ? $booking->getDate()->format('d/m/Y H:i') : 'N/A';

            $messageType = $notificationType === 'checkin' ? 'check-in' : 'checkout';

            $message = "Hello {$customerName},\n\n";
            $message .= "This is a reminder about your vehicle {$messageType}:\n\n";
            $message .= "Booking: {$booking->getReference()}\n";
            $message .= "Date: {$date}\n";
            $message .= "Vehicle: {$vehicleNum}\n";
            $message .= "Location: {$location}\n\n";

            if ($notificationType === 'checkin') {
                $message .= "Please ensure the vehicle is refueled and cleaned before return.\n\n";
            } else {
                $message .= "Please have your documents ready (license, ID, booking confirmation).\n\n";
            }

            $message .= "Thank you for choosing IDRIVE Mauritius!";

            return $message;
        };

        // Send notification using WhatsApp service
        $this->whatsappService->sendNotificationWithTemplate(
            $customerPhone,
            $whatsappTemplate,
            $templateData,
            $template,
            [
                'customerName' => $customerName,
                $dateKey => $booking->getDate() ? $booking->getDate()->format('d/m/Y H:i') : 'N/A',
                'booking' => $booking,
            ],
            $customRenderer
        );
    }

    public function supports(string $channelName, string $notificationType): bool
    {
        return $channelName === 'whatsapp' && in_array($notificationType, ['customer_checkout', 'customer_checkin']);
    }
}