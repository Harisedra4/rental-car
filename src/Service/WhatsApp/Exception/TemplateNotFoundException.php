<?php

namespace App\Service\WhatsApp\Exception;

class TemplateNotFoundException extends \Exception
{
    public function __construct(string $templateName, int $code = 0, ?\Throwable $previous = null)
    {
        parent::__construct("Template '$templateName' not found and no fallback provided", $code, $previous);
    }
}
