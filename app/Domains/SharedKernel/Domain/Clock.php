<?php

declare(strict_types=1);

namespace App\Domains\SharedKernel\Domain;

use Carbon\CarbonImmutable;

interface Clock
{
    public function now(): CarbonImmutable;
}
