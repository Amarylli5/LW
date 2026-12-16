<?php

declare(strict_types=1);

namespace CarLib;

use DateTime;

class Car
{
    /** @var Booking[] */
    protected array $bookings = [];

    public function addBooking(Booking $booking): void
    {
        $this->bookings[] = $booking;
    }

    public function isAvailable(DateTime $start, DateTime $end): bool
    {
        foreach ($this->bookings as $booking) {
            if ($start < $booking->getEndDate()
                && $end > $booking->getStartDate()
            ) {
                return false;
            }
        }

        return true;
    }
}