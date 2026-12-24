<?php

declare(strict_types=1);

use App\Domains\Scheduling\Domain\Booking\Booking;
use App\Domains\Scheduling\Domain\Booking\BookingId;
use App\Domains\Scheduling\Domain\Calendar\CalendarId;
use App\Domains\Scheduling\Domain\Slot\SlotOccupancy;
use App\Domains\SharedKernel\Domain\Id\UserId;
use Carbon\CarbonImmutable;
use Illuminate\Support\Str;

function seatTaken(string $startsAt, int $seat = 1, ?UserId $clientId = null): Booking
{
    return new Booking(
        BookingId::fromString((string) Str::uuid7()),
        CalendarId::fromString((string) Str::uuid7()),
        $clientId ?? newUserId(),
        CarbonImmutable::parse($startsAt, 'UTC'),
        $seat,
    );
}

it('отдаёт первое свободное место, в том числе между занятыми', function (): void {
    $startsAt = CarbonImmutable::parse('2026-12-28 10:00', 'UTC');
    $occupancy = new SlotOccupancy([seatTaken('2026-12-28 10:00', 1), seatTaken('2026-12-28 10:00', 3)]);

    expect($occupancy->freeSeats($startsAt, 3))->toBe(1)
        ->and($occupancy->firstFreeSeat($startsAt, 3))->toBe(2)
        ->and($occupancy->firstFreeSeat($startsAt, 2))->toBeNull();
});

it('закрывает время, которое пересекается с записью на другое начало', function (string $startsAt, int $freeSeats): void {
    $occupancy = new SlotOccupancy([seatTaken('2026-12-28 10:00')]);

    expect($occupancy->freeSeats(CarbonImmutable::parse($startsAt, 'UTC'), 5))->toBe($freeSeats);
})->with([
    'раньше на полчаса' => ['2026-12-28 09:30', 0],
    'позже на полчаса' => ['2026-12-28 10:30', 0],
    'встык до' => ['2026-12-28 09:00', 5],
    'встык после' => ['2026-12-28 11:00', 5],
]);

it('узнаёт клиента, который уже записан', function (): void {
    $clientId = newUserId();
    $startsAt = CarbonImmutable::parse('2026-12-28 10:00', 'UTC');
    $occupancy = new SlotOccupancy([seatTaken('2026-12-28 10:00', clientId: $clientId)]);

    expect($occupancy->isBookedBy($clientId, $startsAt))->toBeTrue()
        ->and($occupancy->isBookedBy(newUserId(), $startsAt))->toBeFalse();
});

it('считает записи вне расписания и сверх лимита', function (): void {
    $occupancy = new SlotOccupancy([
        seatTaken('2026-12-28 10:00', 1),
        seatTaken('2026-12-28 10:00', 2),
        seatTaken('2026-12-28 10:00', 3),
        seatTaken('2026-12-28 15:00'),
    ]);

    expect($occupancy->countOutside([CarbonImmutable::parse('2026-12-28 10:00', 'UTC')], 2))->toBe(2);
});
