<?php

declare(strict_types=1);

use App\Domains\Scheduling\Domain\Calendar\Attendance;
use App\Domains\Scheduling\Domain\Calendar\InvalidGroupCapacity;
use App\Domains\Scheduling\Domain\Calendar\InvalidSchedule;
use App\Domains\Scheduling\Domain\Calendar\WeeklySchedule;
use App\Domains\Scheduling\Domain\Calendar\WorkingInterval;

it('упорядочивает интервалы по дню и времени', function (): void {
    $schedule = weeklySchedule([[2, '10:00', '12:00'], [1, '14:00', '18:00'], [1, '10:00', '13:00']]);

    $order = array_map(
        fn (WorkingInterval $interval): string => $interval->weekday.' '.$interval->startsAt->toString(),
        $schedule->intervals,
    );

    expect($order)->toBe(['1 10:00', '1 14:00', '2 10:00'])
        ->and($schedule->on(1))->toHaveCount(2)
        ->and($schedule->on(3))->toBe([]);
});

it('принимает интервалы встык', function (): void {
    expect(weeklySchedule([[1, '10:00', '12:00'], [1, '12:00', '14:00']])->intervals)->toHaveCount(2);
});

it('отклоняет неверное расписание', function (array $intervals, string $errorCode): void {
    try {
        weeklySchedule($intervals);
        $actualCode = null;
    } catch (InvalidSchedule $error) {
        $actualCode = $error->errorCode;
    }

    expect($actualCode)->toBe($errorCode);
})->with([
    'нет рабочих дней' => [[], 'schedule_without_working_days'],
    'день вне недели' => [[[8, '10:00', '12:00']], 'unknown_weekday'],
    'время вне сетки' => [[[1, '10:15', '12:00']], 'time_outside_grid'],
    'меньше часа' => [[[1, '10:00', '10:30']], 'interval_too_short'],
    'конец раньше начала' => [[[1, '12:00', '10:00']], 'interval_too_short'],
    'пересечение' => [[[1, '12:00', '15:00'], [1, '10:00', '12:30']], 'overlapping_intervals'],
]);

it('ограничивает размер группы', function (int $capacity): void {
    Attendance::group($capacity);
})->with([0, 1, 101])->throws(InvalidGroupCapacity::class);

it('всегда оставляет одно место в индивидуальном формате', function (): void {
    expect(Attendance::individual()->capacity)->toBe(1)
        ->and(WeeklySchedule::notConfigured()->intervals)->toBe([]);
});
