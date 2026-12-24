<?php

declare(strict_types=1);

namespace App\Domains\Scheduling\Application\Query;

use App\Domains\Identity\Application\Contract\UserDirectory;
use App\Domains\Scheduling\Domain\Calendar\CalendarRepository;
use App\Domains\Scheduling\Domain\Calendar\WorkingInterval;
use App\Domains\SharedKernel\Domain\Id\UserId;

final readonly class OwnCalendarQuery
{
    public function __construct(
        private CalendarRepository $calendars,
        private UserDirectory $users,
    ) {}

    public function find(UserId $ownerId): ?OwnCalendarView
    {
        $calendar = $this->calendars->findByOwner($ownerId);

        return $calendar === null ? null : new OwnCalendarView(
            token: $calendar->token,
            title: $calendar->titleFor($this->users->get($ownerId)->fullName),
            timeZone: $calendar->timeZone,
            format: $calendar->attendance->format->value,
            capacity: $calendar->attendance->capacity,
            intervals: array_map(fn (WorkingInterval $interval): array => [
                'weekday' => $interval->weekday,
                'starts_at' => $interval->startsAt->toString(),
                'ends_at' => $interval->endsAt->toString(),
            ], $calendar->schedule->intervals),
        );
    }
}
