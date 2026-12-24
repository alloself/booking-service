<?php

declare(strict_types=1);

namespace App\Domains\Scheduling\Application\Port;

interface CalendarTokenGenerator
{
    public function generate(): string;
}
