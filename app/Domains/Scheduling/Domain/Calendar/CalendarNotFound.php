<?php

declare(strict_types=1);

namespace App\Domains\Scheduling\Domain\Calendar;

use App\Domains\SharedKernel\Domain\Error\NotFoundError;

final class CalendarNotFound extends NotFoundError
{
    public function __construct()
    {
        parent::__construct('calendar_not_found');
    }
}
