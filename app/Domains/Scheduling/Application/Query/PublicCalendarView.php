<?php

declare(strict_types=1);

namespace App\Domains\Scheduling\Application\Query;

final readonly class PublicCalendarView
{
    /** @param array<string, list<SlotView>> $slotsByDate */
    public function __construct(
        public string $token,
        public string $title,
        public string $ownerName,
        public string $timeZone,
        public string $format,
        public int $capacity,
        public array $slotsByDate,
    ) {}
}
