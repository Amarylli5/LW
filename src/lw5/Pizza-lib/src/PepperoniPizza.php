<?php

declare(strict_types=1);

namespace PizzaLib;

class PepperoniPizza extends Pizza
{
    public function __construct()
    {
        parent::__construct('Пепперони', 'томатный', ['пепперони', 'моцарелла', 'перчики']);
    }
}
