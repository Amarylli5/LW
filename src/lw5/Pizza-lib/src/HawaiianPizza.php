<?php

declare(strict_types=1);

namespace PizzaLib;

class HawaiianPizza extends Pizza
{
    public function __construct()
    {
        parent::__construct('Гавайская', 'сливочный', ['курица', 'ананасы', 'моцарелла']);
    }
}
