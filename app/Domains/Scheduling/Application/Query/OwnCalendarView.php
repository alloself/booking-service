<?php

declare(strict_types=1);

namespace App\Domains\Scheduling\Application\Query;

final readonly class OwnCalendarView
{
    /** @param list<array{weekday: int, starts_at: string, ends_at: string}> $intervals */
    public function __construct(
        public ?string $token,
        public string $title,
        public string $timeZone,
        public string $format,
        public int $capacity,
        public array $intervals,
    ) {}
}
