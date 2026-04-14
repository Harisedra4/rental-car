<?php

namespace App\Service\Notification\Channel;

use App\Constant\WhatsappNotificationTemplate;
use App\Model\Booking\BookingInfo;
use App\Service\Notification\NotificationChannelInterface;
use App\Service\WhatsApp\Template\WhatsappTemplateService;
use App\Service\WhatsApp\WhatsAppService;

/**
 * WhatsApp notification channel for booking date changes - sends to renter
 */
class DateChangeWhatsAppChannel implements NotificationChannelInterface
{
    private $whatsAppService;
    private $whatsappTemplateService;

    public function __construct(
        WhatsAppService $whatsAppService,
        WhatsappTemplateService $whatsappTemplateService
    ) {
        $this->whatsAppService = $whatsAppService;
        $this->whatsappTemplateService = $whatsappTemplateService;
    }

    public function send(array $context): void
    {
        if (!$this->whatsAppService->isConfigured()) {
            return;
        }

        $changeType = $context['changeType'];
        $customerPhone = $context['customerPhone'];
        $booking = $context['booking'];
        $oldDate = $context['oldDate'];
        $newDate = $context['newDate'];

        $templateName = $changeType === 'pickup'
            ? WhatsappNotificationTemplate::PICKUP_DATE_CHANGE_NOTIFICATION
            : WhatsappNotificationTemplate::RETURN_DATE_CHANGE_NOTIFICATION;

        // Custom renderer for BookingInfo using WhatsappTemplateService
        $customRenderer = function ($content, $data) use ($booking, $changeType, $oldDate, $newDate) {
            $message = $this->whatsappTemplateService->renderTemplateContent($content, $booking);

            if ($changeType === 'pickup') {
                $message = str_replace('[oldPickupDate]', $oldDate->format('d/m/Y H:i'), $message);
                $message = str_replace('[newPickupDate]', $newDate->format('d/m/Y H:i'), $message);
            } else {
                $message = str_replace('[oldReturnDate]', $oldDate->format('d/m/Y H:i'), $message);
                $message = str_replace('[newReturnDate]', $newDate->format('d/m/Y H:i'), $message);
            }

            return $message;
        };

        $this->whatsAppService->sendNotificationWithTemplate(
            $customerPhone,
            $templateName,
            [],
            null,
            [],
            $customRenderer
        );
    }

    public function supports(string $channelName, string $notificationType): bool
    {
        return $channelName === 'whatsapp' && $notificationType === 'date_change';
    }
}
