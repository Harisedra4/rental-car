<?php

namespace App\Service\WhatsApp\Exception;

class WhatsAppSendException extends \Exception
{
    public function __construct(string $message = 'Failed to send WhatsApp message', int $code = 0, ?\Throwable $previous = null)
    {
        parent::__construct($message, $code, $previous);
    }
}
