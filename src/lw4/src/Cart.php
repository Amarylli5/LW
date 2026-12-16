<?php

declare(strict_types=1);

namespace App;

use InvalidArgumentException;

class Cart
{
    private array $products = [];

    private float $discountPercent = 0.0;

    public function addProduct(string $name, float $price, int $quantity = 1): void
    {
        if ($quantity < 1) {
            throw new InvalidArgumentException('Quantity must be at least 1');
        }

        if ($price < 0) {
            throw new InvalidArgumentException('Price cannot be negative');
        }

        if (isset($this->products[$name])) {
            $this->products[$name]['quantity'] += $quantity;
            return;
        }

        $this->products[$name] = [
            'name' => $name,
            'price' => $price,
            'quantity' => $quantity,
        ];
    }

    public function removeProduct(string $name): void
    {
        unset($this->products[$name]);
    }

    public function applyDiscount(float $percent): void
    {
        if ($percent < 0 || $percent > 100) {
            throw new InvalidArgumentException('Discount must be between 0 and 100');
        }

        $this->discountPercent = $percent;
    }

    public function getTotal(): float
    {
        $total = 0.0;

        foreach ($this->products as $product) {
            $total += $product['price'] * $product['quantity'];
        }

        $total *= 1 - $this->discountPercent / 100;

        return round($total, 2);
    }

    public function getProducts(): array
    {
        return $this->products;
    }
}