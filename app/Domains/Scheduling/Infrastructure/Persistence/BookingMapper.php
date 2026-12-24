<?php

declare(strict_types=1);

namespace App\Domains\Scheduling\Infrastructure\Persistence;

use App\Domains\Scheduling\Domain\Booking\Booking;
use App\Domains\Scheduling\Domain\Booking\BookingId;
use App\Domains\Scheduling\Domain\Calendar\CalendarId;
use App\Domains\SharedKernel\Domain\Id\UserId;

final class BookingMapper
{
    public function toBooking(BookingRecord $record): Booking
    {
        return new Booking(
            BookingId::fromString($record->id),
            CalendarId::fromString($record->calendar_id),
            UserId::fromString($record->user_id),
            $record->starts_at,
            $record->seat,
            $record->canceled_at,
        );
    }

    /** @return array<string, mixed> */
    public function toAttributes(Booking $booking): array
    {
        return [
            'calendar_id' => $booking->calendarId->toString(),
            'user_id' => $booking->clientId->toString(),
            'starts_at' => $booking->startsAt,
            'seat' => $booking->seat,
            'canceled_at' => $booking->canceledAt,
        ];
    }
}
