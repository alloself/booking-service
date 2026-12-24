<?php

declare(strict_types=1);

use App\Domains\Scheduling\Domain\Booking\Booking;
use App\Domains\Scheduling\Domain\Booking\BookingConflict;
use App\Domains\Scheduling\Domain\Booking\BookingId;
use App\Domains\Scheduling\Domain\Calendar\CalendarId;
use Carbon\CarbonImmutable;
use Illuminate\Support\Str;

function bookingAt(string $startsAt): Booking
{
    return new Booking(
        BookingId::fromString((string) Str::uuid7()),
        CalendarId::fromString((string) Str::uuid7()),
        newUserId(),
        CarbonImmutable::parse($startsAt, 'UTC'),
        seat: 1,
    );
}

it('отменяется до начала и помнит время первой отмены', function (): void {
    $booking = bookingAt('2026-12-28 10:00');
    $canceledAt = CarbonImmutable::parse('2026-12-28 09:00', 'UTC');

    $booking->cancel($canceledAt);
    $booking->cancel($canceledAt->addDay());

    expect($booking->canceledAt)->toEqual($canceledAt)
        ->and($booking->isCancelable($canceledAt))->toBeFalse();
});

it('не отменяется после начала', function (): void {
    bookingAt('2026-12-28 10:00')->cancel(CarbonImmutable::parse('2026-12-28 10:00', 'UTC'));
})->throws(BookingConflict::class, 'booking_already_started');
