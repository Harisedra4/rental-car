<?php

namespace App\Message;

/**
 * Message asynchrone pour l'envoi WhatsApp via Wasender.
 * Permet de gérer le rate limiting (10s entre chaque envoi) sans bloquer l'application.
 */
class SendWhatsAppMessage
{
    private $toPhoneE164;
    private $message;

    public function __construct(string $toPhoneE164, string $message)
    {
        $this->toPhoneE164 = $toPhoneE164;
        $this->message = $message;
    }

    public function getToPhoneE164(): string
    {
        return $this->toPhoneE164;
    }

    public function getMessage(): string
    {
        return $this->message;
    }
}
