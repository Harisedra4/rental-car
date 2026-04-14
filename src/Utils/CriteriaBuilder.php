<?php

namespace App\Utils;

use App\Model\Pagination\Criteria;

/**
 * Utilitaire pour construire des critères avec des opérateurs de comparaison
 */
class CriteriaBuilder
{
    /**
     * Constantes pour les opérateurs de comparaison
     */
    public const OPERATOR_LIKE = 'LIKE';
    public const OPERATOR_NOT_LIKE = 'NOT_LIKE';
    public const OPERATOR_STARTS_WITH = 'STARTS_WITH';
    public const OPERATOR_ENDS_WITH = 'ENDS_WITH';
    public const OPERATOR_GT = 'GT';
    public const OPERATOR_GTE = 'GTE';
    public const OPERATOR_LT = 'LT';
    public const OPERATOR_LTE = 'LTE';
    public const OPERATOR_NEQ = 'NEQ';

    /**
     * Crée un critère avec l'opérateur LIKE
     */
    public static function like(string $value): array
    {
        return [
            'value' => $value,
            'operator' => self::OPERATOR_LIKE
        ];
    }

    /**
     * Crée un critère avec l'opérateur NOT_LIKE
     */
    public static function notLike(string $value): array
    {
        return [
            'value' => $value,
            'operator' => self::OPERATOR_NOT_LIKE
        ];
    }

    /**
     * Crée un critère avec l'opérateur STARTS_WITH
     */
    public static function startsWith(string $value): array
    {
        return [
            'value' => $value,
            'operator' => self::OPERATOR_STARTS_WITH
        ];
    }

    /**
     * Crée un critère avec l'opérateur ENDS_WITH
     */
    public static function endsWith(string $value): array
    {
        return [
            'value' => $value,
            'operator' => self::OPERATOR_ENDS_WITH
        ];
    }

    /**
     * Crée un critère avec l'opérateur GT
     */
    public static function greaterThan($value): array
    {
        return [
            'value' => $value,
            'operator' => self::OPERATOR_GT
        ];
    }

    /**
     * Crée un critère avec l'opérateur GTE
     */
    public static function greaterThanOrEqual($value): array
    {
        return [
            'value' => $value,
            'operator' => self::OPERATOR_GTE
        ];
    }

    /**
     * Crée un critère avec l'opérateur LT
     */
    public static function lessThan($value): array
    {
        return [
            'value' => $value,
            'operator' => self::OPERATOR_LT
        ];
    }

    /**
     * Crée un critère avec l'opérateur LTE
     */
    public static function lessThanOrEqual($value): array
    {
        return [
            'value' => $value,
            'operator' => self::OPERATOR_LTE
        ];
    }

    /**
     * Crée un critère avec l'opérateur NEQ
     */
    public static function notEqual($value): array
    {
        return [
            'value' => $value,
            'operator' => self::OPERATOR_NEQ
        ];
    }

    /**
     * Crée un critère avec l'opérateur d'égalité (comportement par défaut)
     */
    public static function equal($value)
    {
        return $value;
    }

    /**
     * Crée un critère de recherche partielle pour une référence
     */
    public static function referenceLike(string $reference): array
    {
        return self::like($reference);
    }

    /**
     * Crée un critère de recherche par nom partiel
     */
    public static function nameLike(string $name): array
    {
        return self::like($name);
    }

    /**
     * Crée un critère de recherche par numéro de plaque partiel
     */
    public static function plateNumberStartsWith(string $plateNumber): array
    {
        return self::startsWith($plateNumber);
    }

    /**
     * Crée un critère de recherche par montant minimum
     */
    public static function amountGreaterThan(float $amount): array
    {
        return self::greaterThan($amount);
    }

    /**
     * Crée un critère de recherche par montant maximum
     */
    public static function amountLessThan(float $amount): array
    {
        return self::lessThan($amount);
    }

    /**
     * Crée un critère de recherche par date de début
     */
    public static function dateFrom(\DateTime $date): array
    {
        return self::greaterThanOrEqual($date);
    }

    /**
     * Crée un critère de recherche par date de fin
     */
    public static function dateTo(\DateTime $date): array
    {
        return self::lessThanOrEqual($date);
    }

    /**
     * Crée un critère d'exclusion de statut
     */
    public static function statusNot(string $status): array
    {
        return self::notEqual($status);
    }
}
