<?php

namespace App\Service\WhatsApp\Sender;

use App\Service\WhatsApp\Exception\InvalidPhoneNumberException;
use Psr\Log\LoggerInterface;
use Symfony\Component\DependencyInjection\ParameterBag\ParameterBagInterface;
use Twilio\Rest\Client;

class TwilioWhatsAppSender implements WhatsAppSenderInterface
{
    private $twilioClient;
    private $fromNumber;
    private $isEnabled;
    private $logger;

    public function __construct(
        ParameterBagInterface $parameterBag,
        LoggerInterface $logger
    ) {
        $this->logger = $logger;

        $this->isEnabled = (bool) ($parameterBag->get('whatsapp.enabled') ?? false);

        if ($this->isEnabled) {
            $accountSid = $parameterBag->get('whatsapp.account_sid');
            $authToken = $parameterBag->get('whatsapp.auth_token');
            $this->fromNumber = $parameterBag->get('whatsapp.from_number');

            if ($accountSid && $authToken && $this->fromNumber) {
                $this->twilioClient = new Client($accountSid, $authToken);
            }
        }
    }

    public function getProviderName(): string
    {
        return 'twilio';
    }

    public function isConfigured(): bool
    {
        return $this->isEnabled && $this->twilioClient !== null && !empty($this->fromNumber);
    }

    /**
     * @throws InvalidPhoneNumberException
     * @throws WhatsAppTransportException
     */
    public function send(string $toPhoneE164, string $message): void
    {
        if (!$this->isConfigured()) {
            // Un provider non configuré ne doit pas être traité comme un échec “transport”:
            // le resolver essayera éventuellement le fallback.
            throw new WhatsAppTransportException('Twilio provider is not configured');
        }

        try {
            $messageInstance = $this->twilioClient->messages->create(
                "whatsapp:{$toPhoneE164}",
                [
                    'from' => "whatsapp:{$this->fromNumber}",
                    'body' => $message,
                ]
            );

            $this->logger->info('WhatsApp message sent successfully via Twilio', [
                'to' => $toPhoneE164,
                'message_sid' => $messageInstance->sid,
            ]);
        } catch (\Throwable $e) {
            $errorMessage = $e->getMessage();

            // Twilio: “is not a valid phone number”
            if (is_string($errorMessage) && str_contains($errorMessage, 'is not a valid phone number')) {
                throw new InvalidPhoneNumberException($errorMessage, (int) $e->getCode(), $e);
            }

            throw new WhatsAppTransportException('Failed to send WhatsApp message via Twilio', (int) $e->getCode(), $e);
        }
    }
}

