<?php

declare(strict_types=1);

use App\Domains\Identity\Infrastructure\Fortify\FortifyServiceProvider;
use App\Domains\Identity\Infrastructure\IdentityServiceProvider;
use App\Domains\Integration\Infrastructure\IntegrationServiceProvider;
use App\Domains\Scheduling\Infrastructure\SchedulingServiceProvider;
use App\Domains\SharedKernel\Infrastructure\SharedKernelServiceProvider;

return [
    SharedKernelServiceProvider::class,
    IdentityServiceProvider::class,
    FortifyServiceProvider::class,
    SchedulingServiceProvider::class,
    IntegrationServiceProvider::class,
];
