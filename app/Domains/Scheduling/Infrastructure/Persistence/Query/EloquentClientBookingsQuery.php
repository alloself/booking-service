<?php

declare(strict_types=1);

namespace App\Domains\Scheduling\Infrastructure\Persistence\Query;

use App\Domains\Identity\Application\Contract\UserDirectory;
use App\Domains\Identity\Application\Contract\UserView;
use App\Domains\Scheduling\Application\Query\ClientBookingsQuery;
use App\Domains\Scheduling\Application\Query\ClientBookingView;
use App\Domains\Scheduling\Domain\Booking\BookingId;
use App\Domains\Scheduling\Domain\Booking\BookingNotFound;
use App\Domains\Scheduling\Infrastructure\Persistence\BookingMapper;
use App\Domains\Scheduling\Infrastructure\Persistence\BookingRecord;
use App\Domains\SharedKernel\Domain\Clock;
use App\Domains\SharedKernel\Domain\Id\UserId;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;

final readonly class EloquentClientBookingsQuery implements ClientBookingsQuery
{
    public function __construct(
        private BookingMapper $mapper,
        private UserDirectory $users,
        private Clock $clock,
    ) {}

    public function all(UserId $clientId): array
    {
        return $this->toViews($this->bookingsOf($clientId)->orderBy('starts_at')->get());
    }

    public function get(UserId $clientId, BookingId $bookingId): ClientBookingView
    {
        return $this->toViews($this->bookingsOf($clientId)->whereKey($bookingId->toString())->get())[0]
            ?? throw new BookingNotFound;
    }

    /** @return Builder<BookingRecord> */
    private function bookingsOf(UserId $clientId): Builder
    {
        return BookingRecord::query()->with('calendar')->where('user_id', $clientId->toString());
    }

    /**
     * @param  Collection<int, BookingRecord>  $records
     * @return list<ClientBookingView>
     */
    private function toViews(Collection $records): array
    {
        $ownerIds = $records->pluck('calendar.user_id')->unique()->values()->all();
        $owners = $this->users->getMany(array_map(UserId::fromString(...), $ownerIds));

        return $records
            ->map(fn (BookingRecord $record): ClientBookingView => $this->toView($record, $owners))
            ->values()
            ->all();
    }

    /** @param array<string, UserView> $owners */
    private function toView(BookingRecord $record, array $owners): ClientBookingView
    {
        $booking = $this->mapper->toBooking($record);
        $calendar = $record->calendar;

        return new ClientBookingView(
            id: $record->id,
            startsAt: $booking->startsAt,
            isCanceled: $booking->isCanceled(),
            isCancelable: $booking->isCancelable($this->clock->now()),
            calendarToken: $calendar->token,
            calendarTitle: $calendar->business_name ?? $owners[$calendar->user_id]->fullName,
            timeZone: $calendar->timezone,
        );
    }
}
