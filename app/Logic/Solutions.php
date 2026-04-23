<?php

namespace App\Logic;

class Solutions
{
    /**
     * Task 3: Longest Substring Without Repeating Characters
     * Approach: Sliding window with a hash map.
     * We keep a window [left, right] and expand right each step.
     * If a character repeats inside the window, move left past it.
     * Time complexity: O(n)
     */
    public static function longestSubstring(string $s): int
    {
        $map  = [];
        $max  = 0;
        $left = 0;

        for ($right = 0; $right < strlen($s); $right++) {
            $char = $s[$right];

            if (isset($map[$char]) && $map[$char] >= $left) {
                $left = $map[$char] + 1;
            }

            $map[$char] = $right;
            $max = max($max, $right - $left + 1);
        }

        return $max;
    }

    /**
     * Task 4: Group Anagrams
     * Approach: Sort each word's characters to generate a common key.
     * Anagrams produce the same sorted key, so we group by it.
     * Time complexity: O(n * k log k) where k = max word length
     */
    public static function groupAnagrams(array $words): array
    {
        $map = [];

        foreach ($words as $word) {
            $chars = str_split($word);
            sort($chars);
            $key = implode('', $chars); // "eat" → "aet"

            $map[$key][] = $word;
        }

        return array_values($map);
    }
}