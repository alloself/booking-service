<?php

declare(strict_types=1);

namespace App\Domains\Scheduling\Application\Calendar;

use App\Domains\Scheduling\Domain\Calendar\Attendance;
use App\Domains\Scheduling\Domain\Calendar\WeeklySchedule;
use App\Domains\SharedKernel\Domain\Id\UserId;

final readonly class ChangeSchedule
{
    public function __construct(
        public UserId $ownerId,
        public Attendance $attendance,
        public WeeklySchedule $schedule,
        public bool $keepsBookingsOutside,
    ) {}
}
