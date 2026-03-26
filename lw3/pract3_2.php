<?php

declare(strict_types=1);
function toSnakeCase(string $input): string
{
    $step1 = preg_replace('/([a-z0-9])([A-Z])/', '$1_$2', $input);
    $step2 = preg_replace('/([A-Z]+)([A-Z][a-z])/', '$1_$2', $step1);
    $snake = strtolower($step2);

    return $snake;
}

echo toSnakeCase('HelloWorld');