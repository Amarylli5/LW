<?php

declare(strict_types=1);

namespace PizzaLib;

abstract class Pizza
{
    /**
     * @param string[] $toppings
     */
    public function __construct(
        protected string $name,
        protected string $sauce,
        protected array $toppings,
    ) {
    }

    public function prepare(): void
    {
        echo "Началась готовка пиццы {$this->name}" . PHP_EOL;
        echo "Добавлен соус {$this->sauce}" . PHP_EOL;
        echo 'Добавлены топики: ' . implode(', ', $this->toppings) . PHP_EOL;
    }

    public function cut(): void
    {
        echo 'Данную пиццу нарезают по диагонали' . PHP_EOL;
    }
}
