<?php

namespace App\MessageHandler;

use App\Message\SendWhatsAppMessage;
use Psr\Log\LoggerInterface;
use Symfony\Component\Messenger\Handler\MessageHandlerInterface;
use WasenderApi\SymfonyBundle\Client\WasenderApiClient;

/**
 * Handler asynchrone pour l'envoi WhatsApp via Wasender.
 * Gère le rate limiting (10 secondes entre chaque envoi) au niveau du transport.
 */
class SendWhatsAppMessageHandler implements MessageHandlerInterface
{
    private $client;
    private $logger;
    private $previousSendTime;
    private $rateLimitSeconds;

    public function __construct(WasenderApiClient $client, LoggerInterface $logger, $rateLimitSeconds = 2)
    {
        $this->client = $client;
        $this->logger = $logger;
        $this->previousSendTime = null;
        $this->rateLimitSeconds = (int) $rateLimitSeconds;
    }

    public function __invoke(SendWhatsAppMessage $message)
    {
        // Rate limiting configurable (par défaut 2s pour plan Basic payant)
        if ($this->previousSendTime !== null) {
            $elapsed = microtime(true) - $this->previousSendTime;
            if ($elapsed < $this->rateLimitSeconds) {
                $waitTime = (int) ceil($this->rateLimitSeconds - $elapsed);
                $this->logger->info('[WhatsApp] Waiting for rate limiting', [
                    'to' => $message->getToPhoneE164(),
                    'waitSeconds' => $waitTime,
                ]);
                sleep($waitTime);
            }
        }

        $this->logger->info('[WhatsApp] Sending message', [
            'to' => $message->getToPhoneE164(),
        ]);

        $toDigits = ltrim($message->getToPhoneE164(), '+');

        try {
            $response = $this->client->sendText($toDigits, $message->getMessage());

            $this->previousSendTime = microtime(true);

            $this->logger->info('[WhatsApp] Message sent successfully', [
                'to' => $toDigits,
                'response' => is_array($response) ? ($response['id'] ?? $response['message_id'] ?? null) : null,
            ]);
        } catch (\Throwable $e) {
            $this->previousSendTime = microtime(true);

            $this->logger->error('[WhatsApp] Failed to send message', [
                'to' => $toDigits,
                'error' => $e->getMessage(),
            ]);

            throw $e;
        }
    }
}
