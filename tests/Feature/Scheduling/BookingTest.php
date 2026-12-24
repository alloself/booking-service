<?php

declare(strict_types=1);

use App\Domains\Identity\Domain\User\User;
use App\Domains\Scheduling\Domain\Booking\Booking;
use App\Domains\Scheduling\Domain\Booking\BookingRepository;
use App\Domains\Scheduling\Domain\Calendar\Attendance;
use App\Domains\Scheduling\Domain\Calendar\CalendarRepository;
use Carbon\CarbonImmutable;
use Illuminate\Database\UniqueConstraintViolationException;

use function Pest\Laravel\getJson;
use function Pest\Laravel\postJson;
use function Pest\Laravel\travelTo;

/** @return list<User> */
function registeredUsers(int $count): array
{
    return array_map(fn (): User => registeredUser(), range(1, $count));
}

it('записывает нового клиента по телефону и показывает запись в кабинете', function (): void {
    $calendar = publishedCalendar();
    requestCode('+79995550000');
    postJson('/register', [
        'phone' => '+79995550000', 'code' => '0000', 'first_name' => 'Анна', 'last_name' => 'Смирнова',
    ])->assertSuccessful();

    postJson("/api/v1/calendars/{$calendar->token}/bookings", ['starts_at' => FIRST_SLOT])->assertCreated();

    getJson('/api/v1/bookings')
        ->assertJsonCount(1)
        ->assertJsonPath('0.starts_at', FIRST_SLOT)
        ->assertJsonPath('0.is_cancelable', true)
        ->assertJsonPath('0.calendar.token', $calendar->token)
        ->assertJsonPath('0.calendar.title', 'Иван Петров');
    expect(freeSeatsByStart($calendar)[FIRST_SLOT])->toBe(0);
});

it('требует входа для записи', function (): void {
    $calendar = publishedCalendar();

    postJson("/api/v1/calendars/{$calendar->token}/bookings", ['starts_at' => FIRST_SLOT])->assertUnauthorized();
});

it('пускает не больше клиентов, чем задано', function (int $capacity): void {
    $calendar = publishedCalendar(capacity: $capacity);

    foreach (registeredUsers($capacity) as $client) {
        book($client, $calendar)->assertCreated();
    }

    book(registeredUser(), $calendar)->assertConflict()->assertJsonPath('code', 'slot_full');
    expect(activeBookings($calendar))->toHaveCount($capacity);
})->with(['индивидуально' => 1, 'группа' => 3]);

it('не записывает одного клиента дважды на одно время', function (): void {
    $calendar = publishedCalendar(capacity: 3);
    $client = registeredUser();

    book($client, $calendar)->assertCreated();
    book($client, $calendar)->assertConflict()->assertJsonPath('code', 'already_booked');
});

it('не записывает на время вне расписания', function (string $startsAt): void {
    book(registeredUser(), publishedCalendar(), $startsAt)
        ->assertConflict()
        ->assertJsonPath('code', 'slot_not_offered');
})->with([
    'между слотами' => '2026-12-28T07:30:00+00:00',
    'после окончания' => '2026-12-28T10:00:00+00:00',
    'в прошлом' => '2026-12-21T07:00:00+00:00',
    'за горизонтом' => '2027-02-01T07:00:00+00:00',
]);

it('не даёт обойти лимит прямой записью в базу', function (): void {
    $calendar = publishedCalendar();
    $bookings = app(BookingRepository::class);

    foreach (registeredUsers(2) as $client) {
        $bookings->save(new Booking(
            $bookings->nextIdentity(),
            $calendar->id,
            $client->id,
            CarbonImmutable::parse(FIRST_SLOT),
            seat: 1,
        ));
    }
})->throws(UniqueConstraintViolationException::class);

it('освобождает место после отмены', function (): void {
    $calendar = publishedCalendar();
    $bookingId = book(registeredUser(), $calendar)->json('id');

    postJson("/api/v1/bookings/{$bookingId}/cancel")->assertOk()->assertJsonPath('is_canceled', true);
    postJson("/api/v1/bookings/{$bookingId}/cancel")->assertOk();

    expect(freeSeatsByStart($calendar)[FIRST_SLOT])->toBe(1);
    book(registeredUser(), $calendar)->assertCreated();
});

it('даёт записаться снова после своей отмены', function (): void {
    $calendar = publishedCalendar();
    $client = registeredUser();
    $bookingId = book($client, $calendar)->json('id');
    postJson("/api/v1/bookings/{$bookingId}/cancel")->assertOk();

    book($client, $calendar)->assertCreated();
});

it('не даёт отменить чужую запись', function (): void {
    $calendar = publishedCalendar();
    $bookingId = book(registeredUser(), $calendar)->json('id');
    signInAs(registeredUser()->id);

    postJson("/api/v1/bookings/{$bookingId}/cancel")->assertNotFound();

    expect(activeBookings($calendar))->toHaveCount(1);
});

it('не даёт отменить начавшуюся запись', function (): void {
    $bookingId = book(registeredUser(), publishedCalendar())->json('id');
    travelTo('2026-12-28 07:10:00');

    postJson("/api/v1/bookings/{$bookingId}/cancel")->assertConflict();
});

it('показывает записи к разным администраторам и не показывает чужие', function (): void {
    $client = registeredUser();
    $first = publishedCalendar();
    $second = publishedCalendar(capacity: 3);
    book(registeredUser(), $second)->assertCreated();
    book($client, $first)->assertCreated();
    book($client, $second)->assertCreated();

    $tokens = getJson('/api/v1/bookings')->assertJsonCount(2)->json('*.calendar.token');

    expect($tokens)->toEqualCanonicalizing([$first->token, $second->token]);
});

it('держит слот закрытым, пока записей больше нового лимита', function (): void {
    $calendar = publishedCalendar(capacity: 4);
    $clients = registeredUsers(4);

    foreach ($clients as $client) {
        book($client, $calendar)->assertCreated();
    }

    $calendar->changeSchedule(Attendance::group(2), $calendar->schedule, 'unused');
    app(CalendarRepository::class)->save($calendar);
    $bookings = activeBookings($calendar);
    $cancel = function (Booking $booking): void {
        $booking->cancel(CarbonImmutable::now());
        app(BookingRepository::class)->save($booking);
    };

    $cancel($bookings[0]);
    $cancel($bookings[1]);
    book(registeredUser(), $calendar)->assertConflict();

    $cancel($bookings[2]);
    book(registeredUser(), $calendar)->assertCreated();
});
