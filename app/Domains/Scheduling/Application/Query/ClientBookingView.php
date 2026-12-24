<?php

declare(strict_types=1);

namespace App\Domains\Scheduling\Application\Query;

use Carbon\CarbonImmutable;

final readonly class ClientBookingView
{
    public function __construct(
        public string $id,
        public CarbonImmutable $startsAt,
        public bool $isCanceled,
        public bool $isCancelable,
        public ?string $calendarToken,
        public string $calendarTitle,
        public string $timeZone,
    ) {}
}
