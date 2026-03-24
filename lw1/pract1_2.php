<?php

$number = 111111;
$m = str_split($number);


if (($m[0] + $m[1] + $m[2]) === ($m[3] + $m[4] + $m[5])) {
    echo "Суммы равны";
} else {
    echo "Суммы НЕ равны";
}