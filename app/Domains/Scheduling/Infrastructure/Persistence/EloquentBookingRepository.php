<?php

declare(strict_types=1);

namespace App\Domains\Scheduling\Infrastructure\Persistence;

use App\Domains\Scheduling\Domain\Booking\Booking;
use App\Domains\Scheduling\Domain\Booking\BookingId;
use App\Domains\Scheduling\Domain\Booking\BookingNotFound;
use App\Domains\Scheduling\Domain\Booking\BookingRepository;
use App\Domains\Scheduling\Domain\Calendar\CalendarId;
use App\Domains\SharedKernel\Domain\Id\UserId;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Str;

final readonly class EloquentBookingRepository implements BookingRepository
{
    public function __construct(private BookingMapper $mapper) {}

    public function nextIdentity(): BookingId
    {
        return BookingId::fromString((string) Str::uuid7());
    }

    public function getOfClient(BookingId $id, UserId $clientId): Booking
    {
        $record = BookingRecord::query()
            ->whereKey($id->toString())
            ->where('user_id', $clientId->toString())
            ->first();

        return $record === null ? throw new BookingNotFound : $this->mapper->toBooking($record);
    }

    public function activeStartingAfter(CalendarId $calendarId, CarbonImmutable $after, ?CarbonImmutable $before = null): array
    {
        return BookingRecord::query()
            ->where('calendar_id', $calendarId->toString())
            ->whereNull('canceled_at')
            ->where('starts_at', '>', $after)
            ->when($before, fn (Builder $query, CarbonImmutable $limit): Builder => $query->where('starts_at', '<', $limit))
            ->get()
            ->map(fn (BookingRecord $record): Booking => $this->mapper->toBooking($record))
            ->values()
            ->all();
    }

    public function save(Booking $booking): void
    {
        BookingRecord::query()->updateOrCreate(
            ['id' => $booking->id->toString()],
            $this->mapper->toAttributes($booking),
        );
    }
}
