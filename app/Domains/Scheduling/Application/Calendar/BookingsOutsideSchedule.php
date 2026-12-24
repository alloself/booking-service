<?php

declare(strict_types=1);

namespace App\Domains\Scheduling\Application\Calendar;

use App\Domains\SharedKernel\Domain\Error\ConflictError;

final class BookingsOutsideSchedule extends ConflictError
{
    public function __construct(private readonly int $bookingsCount)
    {
        parent::__construct('bookings_outside_schedule');
    }

    public function context(): array
    {
        return ['conflicting_bookings' => $this->bookingsCount];
    }
}
