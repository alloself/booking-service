<?php

declare(strict_types=1);

namespace App\Domains\Scheduling\Application\Calendar;

use App\Domains\Scheduling\Domain\Calendar\Calendar;
use App\Domains\Scheduling\Domain\Calendar\CalendarAlreadyExists;
use App\Domains\Scheduling\Domain\Calendar\CalendarRepository;
use App\Domains\SharedKernel\Domain\Id\UserId;

final readonly class OpenCalendarAction
{
    public function __construct(private CalendarRepository $calendars) {}

    public function handle(UserId $ownerId, ?string $businessName, string $timeZone): void
    {
        if ($this->calendars->findByOwner($ownerId) !== null) {
            throw new CalendarAlreadyExists;
        }

        $this->calendars->save(
            Calendar::open($this->calendars->nextIdentity(), $ownerId, $businessName, $timeZone),
        );
    }
}
