<?php

declare(strict_types=1);

namespace App\Domains\Scheduling\Domain\Calendar;

use App\Domains\Scheduling\Domain\Slot\SlotDuration;

final readonly class WorkingInterval
{
    public function __construct(
        public int $weekday,
        public LocalTime $startsAt,
        public LocalTime $endsAt,
    ) {
        if ($weekday < 1 || $weekday > 7) {
            throw InvalidSchedule::unknownWeekday();
        }

        if ($endsAt->minutes - $startsAt->minutes < SlotDuration::MINUTES) {
            throw InvalidSchedule::intervalTooShort();
        }
    }

    public static function of(int $weekday, string $startsAt, string $endsAt): self
    {
        return new self($weekday, LocalTime::fromString($startsAt), LocalTime::fromString($endsAt));
    }

    public function overlaps(self $other): bool
    {
        return $this->weekday === $other->weekday
            && $this->startsAt->minutes < $other->endsAt->minutes
            && $other->startsAt->minutes < $this->endsAt->minutes;
    }
}
