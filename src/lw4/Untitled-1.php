<?php

require __DIR__ . '/../vendor/autoload.php';

use Shop\Cart;

$cart = new Cart();
$cart->addProduct('Apple', 0.99, 3);
$cart->addProduct('Banana', 1.5, 2);
$cart->addProduct('Apple', 0.99, 1);
$cart->applyDiscount(10);

echo 'Total: ' . $cart->getTotal() . PHP_EOL;
print_r($cart->getItems());