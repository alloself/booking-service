<?php

declare(strict_types=1);

namespace App\Domains\Scheduling\Infrastructure;

use App\Domains\Scheduling\Application\Port\CalendarTokenGenerator;
use Illuminate\Support\Str;

final class RandomCalendarTokenGenerator implements CalendarTokenGenerator
{
    private const int LENGTH = 12;

    public function generate(): string
    {
        return Str::lower(Str::random(self::LENGTH));
    }
}
