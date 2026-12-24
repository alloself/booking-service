<?php

declare(strict_types=1);

namespace App\Domains\Scheduling\Domain\Calendar;

use App\Domains\SharedKernel\Domain\Error\ConflictError;

final class CalendarAlreadyExists extends ConflictError
{
    public function __construct()
    {
        parent::__construct('calendar_already_exists');
    }
}
