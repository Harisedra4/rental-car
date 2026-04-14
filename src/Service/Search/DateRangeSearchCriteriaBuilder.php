<?php

namespace App\Service\Search;

use App\Utils\CriteriaBuilder;
use DateTime;

/**
 * Service to build date range search criteria for daily searches
 */
class DateRangeSearchCriteriaBuilder
{
    /**
     * Convert a date string to start and end datetime for daily range search
     *
     * @param string|null $dateInput Date string in m/d/Y format
     * @return array|null Array with 'start' and 'end' datetime strings, or null if invalid
     */
    public function convertToDateRange(?string $dateInput): ?array
    {
        if (!$dateInput) {
            return null;
        }

        $dateObj = DateTime::createFromFormat('m/d/Y', $dateInput);
        if (!$dateObj) {
            return null;
        }

        return [
            'start' => (clone $dateObj)->setTime(0, 0, 0)->format('Y-m-d H:i:s'),
            'end' => (clone $dateObj)->setTime(23, 59, 59)->format('Y-m-d H:i:s')
        ];
    }

    /**
     * Add date range criteria to the criteria array
     *
     * @param array $criteriaArray The criteria array to modify
     * @param string $fieldName The field name in the entity (e.g., 'pickupDate')
     * @param string|null $dateInput The date input string
     * @return array The modified criteria array
     */
    public function addDateRangeCriteria(array $criteriaArray, string $fieldName, ?string $dateInput): array
    {
        $dateRange = $this->convertToDateRange($dateInput);

        if (!$dateRange) {
            return $criteriaArray;
        }

        // Add GTE criteria for start of day
        $criteriaArray[$fieldName . 'Start'] = [
            'value' => $dateRange['start'],
            'operator' => CriteriaBuilder::OPERATOR_GTE,
            'field' => $fieldName
        ];

        // Add LTE criteria for end of day
        $criteriaArray[$fieldName . 'End'] = [
            'value' => $dateRange['end'],
            'operator' => CriteriaBuilder::OPERATOR_LTE,
            'field' => $fieldName
        ];

        return $criteriaArray;
    }

    /**
     * Add multiple date range criteria at once
     *
     * @param array $criteriaArray The initial criteria array
     * @param array $dateFields Associative array where key is field name and value is date input
     *                          Example: ['pickupDate' => '01/15/2025', 'returnDate' => '01/20/2025']
     * @return array The criteria array with all date ranges added
     */
    public function addMultipleDateRangeCriteria(array $criteriaArray, array $dateFields): array
    {
        foreach ($dateFields as $fieldName => $dateInput) {
            $criteriaArray = $this->addDateRangeCriteria($criteriaArray, $fieldName, $dateInput);
        }

        return $criteriaArray;
    }
}