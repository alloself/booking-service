<?php

declare(strict_types=1);

use App\Domains\Scheduling\Domain\Calendar\CalendarRepository;
use App\Domains\Scheduling\Domain\Calendar\WorkingInterval;

use function Pest\Laravel\assertDatabaseCount;
use function Pest\Laravel\getJson;
use function Pest\Laravel\postJson;
use function Pest\Laravel\putJson;

function scheduleInput(array $overrides = []): array
{
    return [
        'format' => 'individual',
        'intervals' => [['weekday' => 1, 'starts_at' => '10:00', 'ends_at' => '13:00']],
        ...$overrides,
    ];
}

it('открывает календарь без ссылки до настройки расписания', function (): void {
    signInAs(registeredUser()->id);
    getJson('/api/v1/calendar')->assertOk()->assertJsonPath('calendar', null);

    postJson('/api/v1/calendar', ['business_name' => 'Барбершоп', 'timezone' => 'Europe/Moscow'])
        ->assertSuccessful()
        ->assertJsonPath('calendar.title', 'Барбершоп')
        ->assertJsonPath('calendar.token', null);
});

it('называет календарь именем администратора, если бизнес не указан', function (): void {
    signInAs(registeredUser(firstName: 'Иван', lastName: 'Петров')->id);

    postJson('/api/v1/calendar', ['business_name' => null, 'timezone' => 'Europe/Moscow'])
        ->assertJsonPath('calendar.title', 'Иван Петров');
});

it('не открывает второй календарь', function (): void {
    signInAs(openedCalendar()->ownerId);

    postJson('/api/v1/calendar', ['timezone' => 'Europe/Moscow'])
        ->assertConflict()
        ->assertJsonPath('code', 'calendar_already_exists');

    assertDatabaseCount('calendars', 1);
});

it('выдаёт ссылку после первой настройки и не меняет её потом', function (): void {
    signInAs(openedCalendar()->ownerId);

    $token = putJson('/api/v1/calendar/schedule', scheduleInput())->assertOk()->json('calendar.token');

    expect($token)->toBeString()->toHaveLength(12);
    putJson('/api/v1/calendar/schedule', scheduleInput(['format' => 'group', 'capacity' => 5]))
        ->assertOk()
        ->assertJsonPath('calendar.token', $token)
        ->assertJsonPath('calendar.capacity', 5);
});

it('оставляет одно место в индивидуальном формате', function (): void {
    signInAs(publishedCalendar(capacity: 5)->ownerId);

    putJson('/api/v1/calendar/schedule', scheduleInput(['capacity' => 7]))
        ->assertOk()
        ->assertJsonPath('calendar.capacity', 1);
});

it('отклоняет неверное расписание', function (array $overrides, string $field): void {
    signInAs(publishedCalendar()->ownerId);

    putJson('/api/v1/calendar/schedule', scheduleInput($overrides))->assertJsonValidationErrorFor($field);
})->with([
    'нет дней' => [['intervals' => []], 'intervals'],
    'группа без лимита' => [['format' => 'group'], 'capacity'],
    'группа из одного' => [['format' => 'group', 'capacity' => 1], 'capacity'],
    'меньше часа' => [['intervals' => [['weekday' => 1, 'starts_at' => '10:00', 'ends_at' => '10:30']]], 'intervals'],
    'несуществующий день' => [['intervals' => [['weekday' => 8, 'starts_at' => '10:00', 'ends_at' => '12:00']]], 'intervals.0.weekday'],
]);

it('не даёт настраивать расписание без календаря', function (): void {
    signInAs(registeredUser()->id);

    putJson('/api/v1/calendar/schedule', scheduleInput())->assertNotFound();
});

it('требует входа', function (): void {
    getJson('/api/v1/calendar')->assertUnauthorized();
});

it('предупреждает о записях вне нового расписания и сохраняет их после подтверждения', function (): void {
    $calendar = publishedCalendar();
    book(registeredUser(), $calendar)->assertCreated();
    $newSchedule = scheduleInput(['intervals' => [['weekday' => 2, 'starts_at' => '10:00', 'ends_at' => '13:00']]]);
    $savedWeekdays = fn (): array => array_map(
        fn (WorkingInterval $interval): int => $interval->weekday,
        app(CalendarRepository::class)->getByToken($calendar->token)->schedule->intervals,
    );
    signInAs($calendar->ownerId);

    putJson('/api/v1/calendar/schedule', $newSchedule)
        ->assertConflict()
        ->assertJsonPath('conflicting_bookings', 1);
    expect($savedWeekdays())->toBe([1]);

    putJson('/api/v1/calendar/schedule', [...$newSchedule, 'keep_conflicting_bookings' => true])->assertOk();
    expect($savedWeekdays())->toBe([2])->and(activeBookings($calendar))->toHaveCount(1);
});

it('закрывает слоты, которые пересекаются с прежней записью после сдвига расписания', function (): void {
    $calendar = publishedCalendar();
    book(registeredUser(), $calendar)->assertCreated();
    signInAs($calendar->ownerId);

    putJson('/api/v1/calendar/schedule', scheduleInput([
        'intervals' => [['weekday' => 1, 'starts_at' => '09:30', 'ends_at' => '12:30']],
        'keep_conflicting_bookings' => true,
    ]))->assertOk();

    expect(array_slice(freeSeatsByStart($calendar), 0, 3))->toBe([
        '2026-12-28T06:30:00+00:00' => 0,
        '2026-12-28T07:30:00+00:00' => 0,
        '2026-12-28T08:30:00+00:00' => 1,
    ]);
});

it('не находит календарь по неизвестной ссылке', function (): void {
    getJson('/api/v1/calendars/unknown')->assertNotFound()->assertJsonPath('code', 'calendar_not_found');
});
