<?php

declare(strict_types=1);

namespace App\Domains\Scheduling\Domain\Booking;

use App\Domains\Scheduling\Domain\Calendar\CalendarId;
use App\Domains\SharedKernel\Domain\Id\UserId;
use Carbon\CarbonImmutable;

interface BookingRepository
{
    public function nextIdentity(): BookingId;

    public function getOfClient(BookingId $id, UserId $clientId): Booking;

    /** @return list<Booking> */
    public function activeStartingAfter(CalendarId $calendarId, CarbonImmutable $after, ?CarbonImmutable $before = null): array;

    public function save(Booking $booking): void;
}
