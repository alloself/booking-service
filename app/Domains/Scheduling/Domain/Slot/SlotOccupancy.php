<?php

declare(strict_types=1);

namespace App\Domains\Scheduling\Domain\Slot;

use App\Domains\Scheduling\Domain\Booking\Booking;
use App\Domains\SharedKernel\Domain\Id\UserId;
use Carbon\CarbonImmutable;

final readonly class SlotOccupancy
{
    /** @var array<int, list<Booking>> */
    private array $bookingsByStart;

    /** @param list<Booking> $activeBookings */
    public function __construct(array $activeBookings)
    {
        $bookingsByStart = [];

        foreach ($activeBookings as $booking) {
            $bookingsByStart[$booking->startsAt->getTimestamp()][] = $booking;
        }

        $this->bookingsByStart = $bookingsByStart;
    }

    public function freeSeats(CarbonImmutable $startsAt, int $capacity): int
    {
        if ($this->overlapsAnotherStart($startsAt)) {
            return 0;
        }

        return max(0, $capacity - count($this->bookingsAt($startsAt)));
    }

    public function firstFreeSeat(CarbonImmutable $startsAt, int $capacity): ?int
    {
        if ($this->freeSeats($startsAt, $capacity) === 0) {
            return null;
        }

        $takenSeats = array_map(fn (Booking $booking): int => $booking->seat, $this->bookingsAt($startsAt));

        return array_find(range(1, $capacity), fn (int $seat): bool => ! in_array($seat, $takenSeats, true));
    }

    public function isBookedBy(UserId $clientId, CarbonImmutable $startsAt): bool
    {
        return array_any(
            $this->bookingsAt($startsAt),
            fn (Booking $booking): bool => $booking->clientId->equals($clientId),
        );
    }

    /** @param list<CarbonImmutable> $offeredStarts */
    public function countOutside(array $offeredStarts, int $capacity): int
    {
        $offeredTimestamps = array_map(fn (CarbonImmutable $start): int => $start->getTimestamp(), $offeredStarts);
        $capacityByStart = array_fill_keys($offeredTimestamps, $capacity);
        $outside = 0;

        foreach ($this->bookingsByStart as $start => $bookings) {
            $outside += max(0, count($bookings) - ($capacityByStart[$start] ?? 0));
        }

        return $outside;
    }

    /** @return list<Booking> */
    private function bookingsAt(CarbonImmutable $startsAt): array
    {
        return $this->bookingsByStart[$startsAt->getTimestamp()] ?? [];
    }

    private function overlapsAnotherStart(CarbonImmutable $startsAt): bool
    {
        $start = $startsAt->getTimestamp();

        return array_any(
            array_keys($this->bookingsByStart),
            fn (int $bookedStart): bool => $bookedStart !== $start
                && abs($bookedStart - $start) < SlotDuration::SECONDS,
        );
    }
}
