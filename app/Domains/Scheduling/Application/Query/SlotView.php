<?php

declare(strict_types=1);

namespace App\Domains\Scheduling\Application\Query;

use Carbon\CarbonImmutable;

final readonly class SlotView
{
    public function __construct(
        public CarbonImmutable $startsAt,
        public int $freeSeats,
    ) {}
}
