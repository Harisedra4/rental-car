<?php

namespace App\Service\WhatsApp\Sender;

use App\Service\WhatsApp\Exception\InvalidPhoneNumberException;

interface WhatsAppSenderInterface
{
    public function getProviderName(): string;

    public function isConfigured(): bool;

    /**
     * @throws InvalidPhoneNumberException If the phone number is invalid for the provider
     * @throws WhatsAppTransportException For transport/provider/API errors
     */
    public function send(string $toPhoneE164, string $message): void;
}

