<?php

namespace App\Service\WhatsApp\Sender;

use App\Message\SendWhatsAppMessage;
use Psr\Log\LoggerInterface;
use Symfony\Component\Messenger\MessageBusInterface;

class WasenderWhatsAppSender implements WhatsAppSenderInterface
{
    private $logger;
    private $messageBus;
    private $kernelEnvironment;
    private $devRedirectTo;

    public function __construct(
        LoggerInterface $logger,
        MessageBusInterface $messageBus,
        string $kernelEnvironment,
        string $devRedirectTo
    ) {
        $this->logger = $logger;
        $this->messageBus = $messageBus;
        $this->kernelEnvironment = $kernelEnvironment;
        $this->devRedirectTo = $devRedirectTo;
    }

    public function getProviderName(): string
    {
        return 'wasender';
    }

    public function isConfigured(): bool
    {
        return true;
    }

    /**
     * Dispatch un message WhatsApp dans la queue asynchrone.
     * Le handler gère automatiquement le rate limiting de 10s entre chaque envoi.
     */
    public function send(string $toPhoneE164, string $message): void
    {
        $originalTo = $toPhoneE164;
        if ($this->kernelEnvironment === 'dev') {
            $redirect = $this->normalizeDevRedirectPhone($this->devRedirectTo);
            if ($redirect !== '') {
                $toPhoneE164 = $redirect;
                $this->logger->notice('WhatsApp dev redirect: recipient replaced', [
                    'original_to' => $originalTo,
                    'redirect_to' => $toPhoneE164,
                ]);
            }
        }

        $this->logger->info('WhatsApp message dispatched to queue', [
            'to' => $toPhoneE164,
        ]);

        $whatsappMessage = new SendWhatsAppMessage($toPhoneE164, $message);
        $this->messageBus->dispatch($whatsappMessage);
    }

    private function normalizeDevRedirectPhone(string $raw): string
    {
        $raw = trim($raw);
        if ($raw === '') {
            return '';
        }
        $digits = preg_replace('/[^0-9+]/', '', $raw);
        if ($digits === null || $digits === '') {
            return '';
        }
        if (!str_starts_with($digits, '+')) {
            $digits = '+'.$digits;
        }

        return $digits;
    }
}

