<?php

namespace App\Service\Notification\Channel;

use App\Service\Notification\NotificationChannelInterface;
use App\Service\WhatsApp\WhatsAppService;

class BookingEditDateChangeClientWhatsAppChannel implements NotificationChannelInterface
{
    private $whatsAppService;

    public function __construct(WhatsAppService $whatsAppService)
    {
        $this->whatsAppService = $whatsAppService;
    }

    public function send(array $context): void
    {
        $customerPhone = $context['customerPhone'] ?? null;
        if (!$customerPhone) {
            return;
        }

        $customerName = $context['customerName'] ?? '';
        $reference = $context['reference'] ?? '';
        $oldPickup = $context['oldPickupDate'] ?? null;
        $oldReturn = $context['oldReturnDate'] ?? null;
        $newPickup = $context['newPickupDate'] ?? null;
        $newReturn = $context['newReturnDate'] ?? null;

        $messageLines = [
            sprintf('Dear %s,', $customerName),
            sprintf('Your booking #%s dates have been updated.', $reference),
            sprintf(
                'Pickup: was %s, now %s.',
                $oldPickup ? $oldPickup->format('d M Y H:i') : 'N/A',
                $newPickup ? $newPickup->format('d M Y H:i') : 'N/A'
            ),
            sprintf(
                'Return: was %s, now %s.',
                $oldReturn ? $oldReturn->format('d M Y H:i') : 'N/A',
                $newReturn ? $newReturn->format('d M Y H:i') : 'N/A'
            ),
            'If this change is not expected, please contact us as soon as possible.',
            'Car Rental Mauritius',
        ];

        $this->whatsAppService->sendMessage($customerPhone, implode("\n", $messageLines));
    }

    public function supports(string $channelName, string $notificationType): bool
    {
        return $channelName === 'whatsapp' && $notificationType === 'booking_edit_date_change_client';
    }
}
