<?php

namespace App\Service\Terms;

class TermsSplitterService
{
    /**
     * Calculate the optimal split index for dividing terms into two balanced columns
     * based on the total character count of titles and descriptions.
     *
     * @param array $terms Array of term objects with title and description properties
     * @return int The index where the second column should start
     */
    public function calculateSplitIndex(array $terms): int
    {
        if (empty($terms)) {
            return 0;
        }

        // Calculate total character count across all terms
        $totalChars = 0;
        $charCounts = [];

        foreach ($terms as $term) {
            $titleLength = mb_strlen($term->getTitle() ?? '');
            // Strip HTML tags from description to get accurate character count
            $descriptionLength = mb_strlen(strip_tags($term->getDescription() ?? ''));

            $termCharCount = $titleLength + $descriptionLength;
            $charCounts[] = $termCharCount;
            $totalChars += $termCharCount;
        }

        // Find the split index where we reach approximately half the characters
        $halfChars = $totalChars / 2;
        $currentChars = 0;
        $splitIndex = 0;

        foreach ($charCounts as $index => $charCount) {
            $currentChars += $charCount;

            // Keep adding terms to the first column until we exceed half
            if ($currentChars < $halfChars) {
                $splitIndex = $index + 1;
            } else {
                break;
            }
        }

        // Ensure we don't split everything into one column
        if ($splitIndex === 0) {
            $splitIndex = 1;
        } elseif ($splitIndex >= count($terms)) {
            $splitIndex = (int) ceil(count($terms) / 2);
        }

        return $splitIndex;
    }

    /**
     * Split terms array into two balanced arrays for two-column layout.
     *
     * @param array $terms Array of term objects
     * @return array [firstColumn => array, secondColumn => array]
     */
    public function splitTerms(array $terms): array
    {
        $splitIndex = $this->calculateSplitIndex($terms);

        return [
            'firstColumn' => array_slice($terms, 0, $splitIndex),
            'secondColumn' => array_slice($terms, $splitIndex),
        ];
    }
}