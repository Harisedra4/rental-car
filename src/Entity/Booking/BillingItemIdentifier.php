<?php

namespace App\Entity\Booking;

/**
 * Identifiants de ligne de facturation (PHP 7.1 : constantes à la place d'un enum).
 */
final class BillingItemIdentifier
{
    const RENTAL = 'rental';

    const BABY_SEAT = 'baby_seat';

    const GPS = 'gps';

    const WIFI = 'wifi';

    const ONE_WAY_RETURN = 'one_way_return';

    const ROOF_RACK = 'roof_rack';

    const ODD_HOURS = 'odd_hours';

    const PRAM = 'pram';

    const ADDITIONAL_DRIVER = 'additional_driver';

    const OTHER = 'other';

    /**
     * @return string[]
     */
    public static function all()
    {
        return [
            self::RENTAL,
            self::BABY_SEAT,
            self::GPS,
            self::WIFI,
            self::ONE_WAY_RETURN,
            self::ROOF_RACK,
            self::ODD_HOURS,
            self::PRAM,
            self::ADDITIONAL_DRIVER,
            self::OTHER,
        ];
    }

    /**
     * @return array<string, string> label => value pour ChoiceType (Symfony attend label => value)
     */
    public static function choicesForForm()
    {
        return [
            'Rental' => self::RENTAL,
            'Baby seat' => self::BABY_SEAT,
            'GPS' => self::GPS,
            'WiFi' => self::WIFI,
            'One way return' => self::ONE_WAY_RETURN,
            'Roof rack' => self::ROOF_RACK,
            'Odd hours' => self::ODD_HOURS,
            'Pram' => self::PRAM,
            'Additional driver' => self::ADDITIONAL_DRIVER,
            'Others' => self::OTHER,
        ];
    }

    /**
     * @param string $itemType
     */
    public static function labelFor($itemType)
    {
        $flip = array_flip(self::choicesForForm());

        return isset($flip[$itemType]) ? $flip[$itemType] : $itemType;
    }
}
