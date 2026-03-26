<?php

$input = [1, 2, 3, 4, 5];
function chunkArray(array $items, int $size): array
{
    if ($size <= 0) {
        return [];
    }

    $result = [];
    $current = [];
    $count = 0;
    foreach ($items as $value) {
        $current[] = $value;
        $count++;

        if ($count === $size) {
            $result[] = $current;
            $current = [];
            $count = 0;
        }
    }

    if ($count > 0) {
        $result[] = $current;
    }
    
    return $result;
}

print_r(chunkArray($input, 2));