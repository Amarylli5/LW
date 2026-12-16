<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use CarLib\Booking;
use CarLib\Car;

$car = new Car();

$car->addBooking(new Booking(
    new DateTime('2026-12-20'),
    new DateTime('2026-12-25'),
));

$car->addBooking(new Booking(
    new DateTime('2026-12-28'),
    new DateTime('2026-12-31'),
));

$test1 = $car->isAvailable(
    new DateTime('2026-12-26'),
    new DateTime('2026-12-27'),
);

$test2 = $car->isAvailable(
    new DateTime('2026-12-24'),
    new DateTime('2026-12-29'),
);

echo 'Свободна с 26.12 по 27.12: ' . var_export($test1, true) . PHP_EOL;
echo 'Свободна с 24.12 по 29.12: ' . var_export($test2, true) . PHP_EOL;

$booking = new Booking(
    new DateTime('2026-12-20'),
    new DateTime('2026-12-25'),
);

echo 'Дней аренды: ' . $booking->getDays() . PHP_EOL;