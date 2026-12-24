<?php

declare(strict_types=1);

namespace App\Domains\SharedKernel\Infrastructure;

use App\Domains\SharedKernel\Domain\Clock;
use Carbon\CarbonImmutable;

final class SystemClock implements Clock
{
    public function now(): CarbonImmutable
    {
        return CarbonImmutable::now('UTC');
    }
}
