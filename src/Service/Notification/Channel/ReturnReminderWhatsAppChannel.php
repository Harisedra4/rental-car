<?php

namespace App\Service\Notification\Channel;

use App\Constant\WhatsappNotificationTemplate;
use App\Repository\Template\Notification\WhatsappRepository;
use App\Service\Notification\NotificationChannelInterface;
use App\Service\WhatsApp\Template\WhatsappTemplateService;
use App\Service\WhatsApp\WhatsAppService;

class ReturnReminderWhatsAppChannel implements NotificationChannelInterface
{
    private $whatsappService;
    private $whatsappTemplateService;
    private $whatsappRepository;

    public function __construct(
        WhatsAppService $whatsappService,
        WhatsappTemplateService $whatsappTemplateService,
        WhatsappRepository $whatsappRepository
    ) {
        $this->whatsappService = $whatsappService;
        $this->whatsappTemplateService = $whatsappTemplateService;
        $this->whatsappRepository = $whatsappRepository;
    }

    public function send(array $context): void
    {
        if (!$this->whatsappService->isConfigured()) {
            throw new \Exception('WhatsApp service is not configured');
        }

        $booking = $context['booking'];
        $customerPhone = $context['customerPhone'];

        $templateContent = $this->getTemplateContent();
        // Backward-compat for older templates that used returnLocation instead of location.
        $templateContent = str_replace('[booking.returnLocation]', '[booking.location]', $templateContent);
        $message = $this->whatsappTemplateService->renderTemplateContent($templateContent, $booking);

        $success = $this->whatsappService->sendMessage($customerPhone, $message);
        if (!$success) {
            throw new \Exception('Failed to send WhatsApp message');
        }
    }

    public function supports(string $channelName, string $notificationType): bool
    {
        return $channelName === 'whatsapp' && $notificationType === 'return_reminder';
    }

    private function getTemplateContent(): string
    {
        $whatsappTemplate = $this->whatsappRepository->findOneBy([
            'name' => WhatsappNotificationTemplate::RETURN_REMINDER_AUTOMATED_NOTIFICATION
        ]);

        if ($whatsappTemplate && $whatsappTemplate->getContent()) {
            return $whatsappTemplate->getContent();
        }

        return "IDRIVE MAURITIUS\n\n"
            . "Dear [renter.fullName],\n\n"
            . "This is a reminder for your upcoming vehicle return.\n\n"
            . "Booking reference: [booking.reference]\n"
            . "Return date & time: [booking.returnDate]\n"
            . "Return location: [booking.returnLocation]\n\n"
            . "Please make sure the vehicle is refueled and cleaned before returning it.\n\n"
            . "If you need to change your booking or have any questions, please contact us as soon as possible.\n\n"
            . "Thank you for choosing IDRIVE Mauritius.";
    }
}

