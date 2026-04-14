<?php

namespace App\Service\Notification;


use InvalidArgumentException;
use Traversable;

class NotificationChannelResolver
{
    /**
     * @var NotificationChannelInterface[]
     */
    private $channels = [];

    /**
     * @param iterable<NotificationChannelInterface> $channels
     */
    public function __construct(iterable $channels)
    {
        $this->channels = $channels instanceof Traversable
            ? iterator_to_array($channels)
            : $channels;
    }

    /**
     * Resolve and return the appropriate notification channel
     *
     * @param string $channelName Channel name (whatsapp, email, sms, etc.)
     * @param string $notificationType Notification type (job_assignment, planning, etc.)
     * @return NotificationChannelInterface
     * @throws InvalidArgumentException
     */
    public function resolve(string $channelName, string $notificationType): NotificationChannelInterface
    {
        foreach ($this->channels as $channel) {
            if ($channel->supports($channelName, $notificationType)) {
                return $channel;
            }
        }

        throw new InvalidArgumentException(sprintf(
            'No channel found that supports "%s" for notification type "%s"',
            $channelName,
            $notificationType
        ));
    }
}
