<?php

namespace App\Service\WhatsApp;

class PhoneNumberNormalizer
{
    /**
     * Normalise les numéros vers un format E.164 “simple” compatible Twilio.
     * La validation stricte (invalid phone) est déléguée au provider.
     */
    public function normalize(string $phone): string
    {
        $phone = preg_replace('/[^0-9+]/', '', $phone);

        if (!str_starts_with($phone, '+')) {
            // Cas historique: Maurice (230)
            if (str_starts_with($phone, '230')) {
                $phone = '+' . $phone;
            } else {
                $phone = '+230' . $phone;
            }
        }

        return $phone;
    }
}

