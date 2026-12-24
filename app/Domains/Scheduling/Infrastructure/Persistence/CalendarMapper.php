<?php

declare(strict_types=1);

namespace App\Domains\Scheduling\Infrastructure\Persistence;

use App\Domains\Scheduling\Domain\Calendar\Attendance;
use App\Domains\Scheduling\Domain\Calendar\Calendar;
use App\Domains\Scheduling\Domain\Calendar\CalendarId;
use App\Domains\Scheduling\Domain\Calendar\WeeklySchedule;
use App\Domains\Scheduling\Domain\Calendar\WorkingInterval;
use App\Domains\SharedKernel\Domain\Id\UserId;

final class CalendarMapper
{
    public function toCalendar(CalendarRecord $record): Calendar
    {
        $intervals = $record->intervals
            ->map(fn (ScheduleIntervalRecord $interval): WorkingInterval => WorkingInterval::of(
                $interval->weekday,
                $this->withoutSeconds($interval->starts_at),
                $this->withoutSeconds($interval->ends_at),
            ))
            ->all();

        return new Calendar(
            CalendarId::fromString($record->id),
            UserId::fromString($record->user_id),
            $record->business_name,
            $record->timezone,
            Attendance::of($record->format, $record->capacity),
            $intervals === [] ? WeeklySchedule::notConfigured() : WeeklySchedule::of(...$intervals),
            $record->token,
        );
    }

    /** @return array<string, mixed> */
    public function toAttributes(Calendar $calendar): array
    {
        return [
            'user_id' => $calendar->ownerId->toString(),
            'token' => $calendar->token,
            'business_name' => $calendar->businessName,
            'timezone' => $calendar->timeZone,
            'format' => $calendar->attendance->format,
            'capacity' => $calendar->attendance->capacity,
        ];
    }

    /** @return list<array<string, mixed>> */
    public function toIntervalAttributes(Calendar $calendar): array
    {
        return array_map(fn (WorkingInterval $interval): array => [
            'weekday' => $interval->weekday,
            'starts_at' => $interval->startsAt->toString(),
            'ends_at' => $interval->endsAt->toString(),
        ], $calendar->schedule->intervals);
    }

    private function withoutSeconds(string $time): string
    {
        return substr($time, 0, 5);
    }
}
