<?php

declare(strict_types=1);

namespace CarLib;

use DateTime;

class Booking
{
    public function __construct(
        protected DateTime $startDate,
        protected DateTime $endDate,
    ) {
    }

    public function getStartDate(): DateTime
    {
        return $this->startDate;
    }

    public function getEndDate(): DateTime
    {
        return $this->endDate;
    }

    public function getDays(): int
    {
        $diff = $this->startDate->diff($this->endDate);

        return $diff->days;
    }

    public function overlaps(Booking $other): bool
    {
        return $this->startDate < $other->getEndDate()
            && $this->endDate > $other->getStartDate();
    }
}