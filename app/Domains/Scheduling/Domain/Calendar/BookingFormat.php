<?php

declare(strict_types=1);

namespace App\Domains\Scheduling\Domain\Calendar;

enum BookingFormat: string
{
    case Individual = 'individual';
    case Group = 'group';
}
