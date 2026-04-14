<?php

namespace App\Service\Notification\Channel;

use App\Constant\WhatsappNotificationTemplate as WhatsappTemplateNames;
use App\Model\Booking\BookingInfo;
use App\Service\Notification\NotificationChannelInterface;
use App\Service\WhatsApp\Template\WhatsappTemplateService;
use App\Service\WhatsApp\WhatsAppService;

class PlanningWhatsAppChannel implements NotificationChannelInterface
{
    private $whatsappService;
    private $whatsappTemplateService;

    public function __construct(
        WhatsAppService $whatsappService,
        WhatsappTemplateService $whatsappTemplateService
    ) {
        $this->whatsappService = $whatsappService;
        $this->whatsappTemplateService = $whatsappTemplateService;
    }

    public function send(array $context): void
    {
        $booking = $context['booking'];
        $actionType = $context['actionType'];
        $customerPhone = $context['customerPhone'];
        $template = $context['template'];
        $templateParams = $context['templateParams'];

        if ($actionType === BookingInfo::ACTION_TYPE_PICKUP) {
            $templateName = WhatsappTemplateNames::WELCOME_NOTIFICATION;
        } elseif ($actionType === BookingInfo::ACTION_TYPE_RETURN) {
            $templateName = WhatsappTemplateNames::RETURN_REMINDER_NOTIFICATION;
        } elseif ($actionType === 'rejected' || $actionType === 'canceled') {
            $templateName = WhatsappTemplateNames::BOOKING_REJECTED_NOTIFICATION;
        } else {
            $templateName = WhatsappTemplateNames::WELCOME_NOTIFICATION;
        }

        // Custom renderer for BookingInfo using WhatsappTemplateService
        $customRenderer = function($content, $data) use ($booking) {
            return $this->whatsappTemplateService->renderTemplateContent($content, $booking);
        };

        $this->whatsappService->sendNotificationWithTemplate(
            $customerPhone,
            $templateName,
            [],
            $template,
            $templateParams,
            $customRenderer
        );
    }

    public function supports(string $channelName, string $notificationType): bool
    {
        return $channelName === 'whatsapp' && $notificationType === 'planning';
    }
}
