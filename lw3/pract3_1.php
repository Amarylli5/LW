<?php

$text = "hello world hello";
function worCount(string $text): array
{
    $words = preg_split('/\P{L}+/u', $text, -1, PREG_SPLIT_NO_EMPTY);
    if ($words === false) {
        return [];
    }
    $counts = [];
    foreach ($words as $w) {
        $w = trim($w);
        if ($w === '') {
            continue;
        }
        $counts[$w] = ($counts[$w] ?? 0) + 1;
    }
    return $counts;
}

print_r(worCount($text));