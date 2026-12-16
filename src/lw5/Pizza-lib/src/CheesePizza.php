<?php

declare(strict_types=1);

namespace PizzaLib;

class CheesePizza extends Pizza
{
    public function __construct()
    {
        parent::__construct('Сырная', 'томатный', ['моцарелла', 'пармезан', 'орегано']);
    }
}
