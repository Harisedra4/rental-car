<?php

namespace App\Service\WhatsApp\Exception;

class WhatsAppNotConfiguredException extends \Exception
{
    public function __construct(string $message = 'WhatsApp service is not configured', int $code = 0, ?\Throwable $previous = null)
    {
        parent::__construct($message, $code, $previous);
    }
}
