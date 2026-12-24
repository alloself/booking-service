<?php

declare(strict_types=1);

use App\Domains\Scheduling\Domain\Calendar\Attendance;
use App\Domains\Scheduling\Domain\Calendar\Calendar;
use App\Domains\Scheduling\Domain\Calendar\CalendarId;
use App\Domains\Scheduling\Domain\Slot\SlotPlanner;
use Carbon\CarbonImmutable;
use Illuminate\Support\Str;

/**
 * @param  list<array{int, string, string}>  $intervals
 * @return list<string>
 */
function plannedStarts(array $intervals, string $timeZone, string $now, int $horizonDays = 30): array
{
    $calendar = Calendar::open(CalendarId::fromString((string) Str::uuid7()), newUserId(), null, $timeZone);
    $calendar->changeSchedule(Attendance::individual(), weeklySchedule($intervals), 'token');

    return array_map(
        fn (CarbonImmutable $startsAt): string => $startsAt->toIso8601String(),
        new SlotPlanner($horizonDays)->offeredStarts($calendar, CarbonImmutable::parse($now, 'UTC')),
    );
}

it('предлагает часовые слоты без прошедших и без неполных', function (): void {
    $starts = plannedStarts([[1, '10:00', '13:30']], 'Europe/Moscow', '2026-12-28 07:30');

    expect(array_slice($starts, 0, 3))->toBe([
        '2026-12-28T08:00:00+00:00',
        '2026-12-28T09:00:00+00:00',
        '2027-01-04T07:00:00+00:00',
    ])->and(array_last($starts))->toBe('2027-01-25T09:00:00+00:00');
});

it('не предлагает слот, который начинается прямо сейчас', function (): void {
    expect(plannedStarts([[1, '10:00', '12:00']], 'Europe/Moscow', '2026-12-28 07:00', horizonDays: 1))
        ->toBe(['2026-12-28T08:00:00+00:00']);
});

it('считает дни в часовом поясе календаря', function (): void {
    expect(plannedStarts([[2, '08:00', '09:00']], 'Asia/Vladivostok', '2026-12-28 20:00', horizonDays: 1))
        ->toBe(['2026-12-28T22:00:00+00:00']);
});

it('пропускает час, которого нет при переводе часов', function (): void {
    expect(plannedStarts([[7, '01:00', '05:00']], 'Europe/Berlin', '2027-03-27 12:00', horizonDays: 2))->toBe([
        '2027-03-28T00:00:00+00:00',
        '2027-03-28T01:00:00+00:00',
        '2027-03-28T02:00:00+00:00',
    ]);
});
