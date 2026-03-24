<?php

$mass = [1, 2, 3, 4, 5];

$n = count($mass);
if ($n > 1) {
    $l = $mass[$n - 1];
    for ($i = $n - 1; $i >= 1; $i--) {
        $mass[$i] = $mass[$i - 1];
    }
    $mass[0] = $l;
}

print_r($mass);