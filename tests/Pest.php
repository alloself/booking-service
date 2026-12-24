<?php

declare(strict_types=1);

use App\Domains\Identity\Domain\User\PersonName;
use App\Domains\Identity\Domain\User\PhoneNumber;
use App\Domains\Identity\Domain\User\User;
use App\Domains\Identity\Domain\User\UserRepository;
use App\Domains\Identity\Infrastructure\Persistence\UserRecord;
use App\Domains\Scheduling\Domain\Booking\Booking;
use App\Domains\Scheduling\Domain\Booking\BookingRepository;
use App\Domains\Scheduling\Domain\Calendar\Attendance;
use App\Domains\Scheduling\Domain\Calendar\Calendar;
use App\Domains\Scheduling\Domain\Calendar\CalendarRepository;
use App\Domains\Scheduling\Domain\Calendar\WeeklySchedule;
use App\Domains\Scheduling\Domain\Calendar\WorkingInterval;
use App\Domains\SharedKernel\Domain\Id\UserId;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\DatabaseTruncation;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Illuminate\Testing\TestResponse;
use Tests\TestCase;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\getJson;
use function Pest\Laravel\postJson;
use function Pest\Laravel\travelTo;

const FIRST_SLOT = '2026-12-28T07:00:00+00:00';

pest()->extend(TestCase::class)
    ->use(RefreshDatabase::class)
    ->beforeEach(fn () => travelTo('2026-12-28 05:00:00'))
    ->in('Feature');

pest()->extend(TestCase::class)
    ->use(DatabaseTruncation::class)
    ->in('Concurrency');

function newUserId(): UserId
{
    return UserId::fromString((string) Str::uuid7());
}

function registeredUser(?string $phone = null, string $firstName = 'Анна', string $lastName = 'Смирнова'): User
{
    static $sequence = 0;
    $sequence++;

    $user = new User(
        newUserId(),
        PhoneNumber::fromString($phone ?? sprintf('+7999%07d', $sequence)),
        new PersonName($firstName, $lastName),
    );
    app(UserRepository::class)->save($user);

    return $user;
}

function signInAs(UserId $userId): void
{
    actingAs(UserRecord::query()->findOrFail($userId->toString()));
}

/** @param list<array{int, string, string}> $intervals */
function weeklySchedule(array $intervals = [[1, '10:00', '13:00']]): WeeklySchedule
{
    return WeeklySchedule::of(...array_map(
        fn (array $interval): WorkingInterval => WorkingInterval::of(...$interval),
        $intervals,
    ));
}

function openedCalendar(?UserId $ownerId = null, ?string $businessName = null, string $timeZone = 'Europe/Moscow'): Calendar
{
    $calendars = app(CalendarRepository::class);
    $calendar = Calendar::open(
        $calendars->nextIdentity(),
        $ownerId ?? registeredUser(firstName: 'Иван', lastName: 'Петров')->id,
        $businessName,
        $timeZone,
    );
    $calendars->save($calendar);

    return $calendar;
}

/** @param list<array{int, string, string}> $intervals */
function publishedCalendar(
    int $capacity = 1,
    array $intervals = [[1, '10:00', '13:00']],
    string $timeZone = 'Europe/Moscow',
): Calendar {
    $calendar = openedCalendar(timeZone: $timeZone);
    $calendar->changeSchedule(
        $capacity > 1 ? Attendance::group($capacity) : Attendance::individual(),
        weeklySchedule($intervals),
        Str::lower(Str::random(12)),
    );
    app(CalendarRepository::class)->save($calendar);

    return $calendar;
}

/** @return list<Booking> */
function activeBookings(Calendar $calendar): array
{
    return app(BookingRepository::class)->activeStartingAfter($calendar->id, CarbonImmutable::now()->subYear());
}

/** @return array<string, int> */
function freeSeatsByStart(Calendar $calendar): array
{
    return collect(getJson("/api/v1/calendars/{$calendar->token}")->assertOk()->json('days'))
        ->flatMap(fn (array $day): array => $day['slots'])
        ->pluck('free_seats', 'starts_at')
        ->all();
}

function book(User $client, Calendar $calendar, string $startsAt = FIRST_SLOT): TestResponse
{
    signInAs($client->id);

    return postJson("/api/v1/calendars/{$calendar->token}/bookings", ['starts_at' => $startsAt]);
}

function requestCode(string $phone): void
{
    postJson('/api/v1/verification-codes', ['phone' => $phone])->assertNoContent();
}
