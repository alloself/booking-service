<?php

declare(strict_types=1);

namespace App\Domains\Scheduling\Domain\Calendar;

final readonly class LocalTime
{
    private const string HALF_HOUR_GRID = '/^([01]\d|2[0-3]):(00|30)$/';

    private function __construct(public int $minutes) {}

    public static function fromString(string $time): self
    {
        if (preg_match(self::HALF_HOUR_GRID, $time, $parts) !== 1) {
            throw InvalidSchedule::timeOutsideGrid();
        }

        return new self((int) $parts[1] * 60 + (int) $parts[2]);
    }

    public function toString(): string
    {
        return sprintf('%02d:%02d', intdiv($this->minutes, 60), $this->minutes % 60);
    }
}
