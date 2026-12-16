<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use App\Cart;
use App\RateLimiter;

$cart = new Cart();
$cart->addProduct('Apple', 10.0, 2);
$cart->addProduct('Milk', 55.5);
$cart->addProduct('Apple', 10.0);

echo $cart->getTotal() . PHP_EOL;

$cart->applyDiscount(10);
echo $cart->getTotal() . PHP_EOL;

$limiter = new RateLimiter(limit: 3, interval: 10);

var_dump($limiter->allow());
var_dump($limiter->allow());
var_dump($limiter->allow());
var_dump($limiter->allow());

sleep(11);

var_dump($limiter->allow());