<?php

declare(strict_types=1);

namespace App\Domains\Scheduling\Domain\Calendar;

final readonly class Attendance
{
    private const int MIN_GROUP_CAPACITY = 2;

    private const int MAX_GROUP_CAPACITY = 100;

    private function __construct(
        public BookingFormat $format,
        public int $capacity,
    ) {}

    public static function individual(): self
    {
        return new self(BookingFormat::Individual, 1);
    }

    public static function group(int $capacity): self
    {
        if ($capacity < self::MIN_GROUP_CAPACITY || $capacity > self::MAX_GROUP_CAPACITY) {
            throw new InvalidGroupCapacity;
        }

        return new self(BookingFormat::Group, $capacity);
    }

    public static function of(BookingFormat $format, int $capacity): self
    {
        return match ($format) {
            BookingFormat::Individual => self::individual(),
            BookingFormat::Group => self::group($capacity),
        };
    }
}
