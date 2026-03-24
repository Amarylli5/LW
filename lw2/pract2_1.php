<?php

$sred = 0;
$users = [
    ["name" => "Ivan", "age" => 25],
    ["name" => "Petr", "age" => 17],
    ["name" => "Olga", "age" => 60],
];

foreach ($users as $user) {
    $sred += $user["age"];
}
$sred = $sred / count($users);

echo $sred;