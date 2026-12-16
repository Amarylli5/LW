<?php

declare(strict_types=1);

namespace PizzaLib;

use InvalidArgumentException;

class ItalianPizzaStore extends PizzaStore
{
    public function createPizza(string $type): Pizza
    {
        return match ($type) {
            'cheese' => new CheesePizza(),
            'pepperoni' => new PepperoniPizza(),
            'hawaiian' => new HawaiianPizza(),
            default => throw new InvalidArgumentException("Unknown pizza type: {$type}"),
        };
    }
}
