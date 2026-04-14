<?php

namespace App\Service\Notification;

interface NotificationChannelInterface
{
    /**
     * Send notification through this channel
     *
     * @param array $context Notification context data
     * @return void
     * @throws \Exception
     */
    public function send(array $context): void;

    /**
     * Check if this channel supports the given channel name and notification type
     *
     * @param string $channelName Channel name (whatsapp, email, sms, etc.)
     * @param string $notificationType Notification type (job_assignment, planning, etc.)
     * @return bool
     */
    public function supports(string $channelName, string $notificationType): bool;
}
