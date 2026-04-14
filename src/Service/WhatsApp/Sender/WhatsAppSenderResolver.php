<?php

namespace App\Service\WhatsApp\Sender;

use App\Service\WhatsApp\Exception\InvalidPhoneNumberException;
use Psr\Log\LoggerInterface;
use Symfony\Component\DependencyInjection\ParameterBag\ParameterBagInterface;

class WhatsAppSenderResolver
{
    /** @var array<string,WhatsAppSenderInterface> */
    private $sendersByProvider = [];

    private $logger;
    private $primaryProvider;
    private $fallbackEnabled;
    private $fallbackProvider;

    /**
     * @param iterable<WhatsAppSenderInterface> $senders
     */
    public function __construct(
        iterable $senders,
        ParameterBagInterface $parameterBag,
        LoggerInterface $logger
    ) {
        $this->logger = $logger;

        foreach ($senders as $sender) {
            $this->sendersByProvider[$sender->getProviderName()] = $sender;
        }

        $this->primaryProvider = $parameterBag->has('whatsapp.provider')
            ? (string) $parameterBag->get('whatsapp.provider')
            : 'twilio';

        if ($parameterBag->has('whatsapp.fallback_enabled')) {
            $rawFallbackEnabled = $parameterBag->get('whatsapp.fallback_enabled');
            $this->fallbackEnabled = is_bool($rawFallbackEnabled)
                ? $rawFallbackEnabled
                : (bool) filter_var($rawFallbackEnabled, FILTER_VALIDATE_BOOLEAN);
        } else {
            $this->fallbackEnabled = false;
        }

        $this->fallbackProvider = $parameterBag->has('whatsapp.fallback_provider')
            ? (string) $parameterBag->get('whatsapp.fallback_provider')
            : '';
    }

    public function isConfigured(): bool
    {
        $primary = $this->sendersByProvider[$this->primaryProvider] ?? null;
        if ($primary && $primary->isConfigured()) {
            return true;
        }

        if ($this->fallbackEnabled && $this->fallbackProvider !== '') {
            $fallback = $this->sendersByProvider[$this->fallbackProvider] ?? null;
            if ($fallback && $fallback->isConfigured()) {
                return true;
            }
        }

        return false;
    }

    /**
     * @throws InvalidPhoneNumberException
     * @throws WhatsAppTransportException
     */
    public function send(string $toPhoneE164, string $message): void
    {
        $primary = $this->sendersByProvider[$this->primaryProvider] ?? null;
        $fallback = ($this->fallbackEnabled && $this->fallbackProvider !== '')
            ? ($this->sendersByProvider[$this->fallbackProvider] ?? null)
            : null;

        $primaryConfigured = $primary && $primary->isConfigured();
        if ($primaryConfigured) {
            try {
                $primary->send($toPhoneE164, $message);
                return;
            } catch (InvalidPhoneNumberException $e) {
                // Pas de fallback sur “invalid phone”: le problème est (quasi) identique quel que soit le provider.
                throw $e;
            } catch (WhatsAppTransportException $e) {
                $this->logger->warning('WhatsApp primary provider failed, attempting fallback', [
                    'primaryProvider' => $this->primaryProvider,
                    'fallbackProvider' => $fallback ? $fallback->getProviderName() : null,
                    'error' => $e->getMessage(),
                ]);
            }
        } else {
            $this->logger->warning('WhatsApp primary provider not configured', [
                'primaryProvider' => $this->primaryProvider,
            ]);
        }

        if ($fallback && $fallback->isConfigured()) {
            $fallback->send($toPhoneE164, $message);
            return;
        }

        // On n’a pas de fallback opérationnel: remonter une erreur explicite.
        if ($primary && $primaryConfigured === false) {
            throw new WhatsAppTransportException(sprintf(
                'No WhatsApp sender configured (primary=%s%s)',
                $this->primaryProvider,
                $fallback ? sprintf(', fallback=%s configured=%s', $fallback->getProviderName(), $fallback->isConfigured() ? 'true' : 'false') : ''
            ));
        }

        throw new WhatsAppTransportException('Failed to send WhatsApp message (no provider succeeded)');
    }
}

