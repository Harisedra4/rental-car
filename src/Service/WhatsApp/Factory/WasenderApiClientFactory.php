<?php

namespace App\Service\WhatsApp\Factory;

use WasenderApi\SymfonyBundle\Client\WasenderApiClient;

class WasenderApiClientFactory
{
    public static function create($apiKey)
    {
        if (!is_string($apiKey) || trim($apiKey) === '') {
            throw new \RuntimeException('Wasender API key is not configured');
        }

        return new WasenderApiClient($apiKey);
    }
}
