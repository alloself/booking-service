<?php

declare(strict_types=1);

namespace App\Domains\Scheduling\Domain\Slot;

use App\Domains\Scheduling\Domain\Calendar\Calendar;
use App\Domains\Scheduling\Domain\Calendar\WorkingInterval;
use Carbon\CarbonImmutable;

final readonly class SlotPlanner
{
    public function __construct(private int $horizonDays) {}

    /** @return list<CarbonImmutable> */
    public function offeredStarts(Calendar $calendar, CarbonImmutable $now): array
    {
        $today = $now->setTimezone($calendar->timeZone)->startOfDay();
        $starts = [];

        for ($dayOffset = 0; $dayOffset < $this->horizonDays; $dayOffset++) {
            $date = $today->addDays($dayOffset);

            foreach ($calendar->schedule->on($date->dayOfWeekIso) as $interval) {
                array_push($starts, ...$this->futureStartsWithin($interval, $date, $now));
            }
        }

        return $starts;
    }

    public function offers(Calendar $calendar, CarbonImmutable $startsAt, CarbonImmutable $now): bool
    {
        return array_any(
            $this->offeredStarts($calendar, $now),
            fn (CarbonImmutable $offeredStart): bool => $offeredStart->equalTo($startsAt),
        );
    }

    /** @return list<CarbonImmutable> */
    private function futureStartsWithin(WorkingInterval $interval, CarbonImmutable $date, CarbonImmutable $now): array
    {
        $lastStart = $interval->endsAt->minutes - SlotDuration::MINUTES;
        $starts = [];

        for ($minute = $interval->startsAt->minutes; $minute <= $lastStart; $minute += SlotDuration::MINUTES) {
            $startsAt = $date->setTime(intdiv($minute, 60), $minute % 60);
            $existsOnLocalClock = $startsAt->hour * 60 + $startsAt->minute === $minute;

            if ($existsOnLocalClock && $startsAt->greaterThan($now)) {
                $starts[] = $startsAt->utc();
            }
        }

        return $starts;
    }
}
