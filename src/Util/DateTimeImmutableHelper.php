<?php

namespace App\Util;

/**
 * Conversion DateTimeInterface → DateTimeImmutable compatible PHP 7.1
 * (DateTimeImmutable::createFromInterface existe seulement depuis PHP 8.0).
 */
final class DateTimeImmutableHelper
{
    public static function fromInterface(\DateTimeInterface $dateTime): \DateTimeImmutable
    {
        if ($dateTime instanceof \DateTimeImmutable) {
            return $dateTime;
        }

        return \DateTimeImmutable::createFromMutable($dateTime);
    }
}
