<?php

namespace App\Utils;

class Similarity
{
    /**
     * Calculate similarity between two strings using word overlap
     */
    public static function calculate(string $text1, string $text2): float
    {
        $words1 = self::extractWords($text1);
        $words2 = self::extractWords($text2);

        if (empty($words1) || empty($words2)) {
            return 0.0;
        }

        $intersection = count(array_intersect($words1, $words2));
        $union = count(array_unique(array_merge($words1, $words2)));

        if ($union === 0) {
            return 0.0;
        }

        return $intersection / $union;
    }

    /**
     * Extract meaningful words from text
     */
    private static function extractWords(string $text): array
    {
        // Convert to lowercase and remove special characters
        $text = mb_strtolower($text, 'UTF-8');
        $text = preg_replace('/[^\p{L}\p{N}\s]/u', ' ', $text);
        
        // Split into words
        $words = preg_split('/\s+/', $text, -1, PREG_SPLIT_NO_EMPTY);
        
        // Filter out short words (less than 3 characters)
        $words = array_filter($words, function($word) {
            return mb_strlen($word, 'UTF-8') >= 3;
        });

        return array_values($words);
    }
}

