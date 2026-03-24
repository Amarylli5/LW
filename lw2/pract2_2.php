<?php

$i;
$f;
$mass = [2, 52, 1, 34, 100, 5];

for($i=1; $i < count($mass); ++$i) {
    if ($mass[$i] > $mass[$i-1]) {
    $f = $mass[$i];
    }
    else {
    $f = $mass[$i-1];  
    }
}

echo $f;