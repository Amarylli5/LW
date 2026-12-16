<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use PizzaLib\ItalianPizzaStore;

$store = new ItalianPizzaStore();

$store->orderPizza('cheese');
echo PHP_EOL;
$store->orderPizza('hawaiian');