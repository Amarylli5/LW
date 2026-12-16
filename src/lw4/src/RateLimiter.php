<?php

declare(strict_types=1);

namespace App;

use RuntimeException;

class RateLimiter
{
    private array $requests = [];

    public function __construct(
        private readonly int $limit,
        private readonly int $interval,
    ) {
        if ($limit < 1) {
            throw new RuntimeException('Limit must be a positive integer');
        }

        if ($interval < 1) {
            throw new RuntimeException('Interval must be a positive integer');
        }
    }

    public function allow(): bool
    {
        $now = microtime(true);
        $windowStart = $now - $this->interval;

        $this->requests = array_values(
            array_filter($this->requests, static fn (float $time): bool => $time > $windowStart)
        );

        if (count($this->requests) >= $this->limit) {
            return false;
        }

        $this->requests[] = $now;

        return true;
    }
}