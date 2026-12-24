<?php

declare(strict_types=1);

namespace App\Domains\Scheduling\Domain\Booking;

use App\Domains\Scheduling\Domain\Calendar\CalendarId;
use App\Domains\Scheduling\Domain\Slot\SlotDuration;
use App\Domains\SharedKernel\Domain\Id\UserId;
use Carbon\CarbonImmutable;

final class Booking
{
    public function __construct(
        public readonly BookingId $id,
        public readonly CalendarId $calendarId,
        public readonly UserId $clientId,
        public readonly CarbonImmutable $startsAt,
        public readonly int $seat,
        public private(set) ?CarbonImmutable $canceledAt = null,
    ) {}

    public function endsAt(): CarbonImmutable
    {
        return $this->startsAt->addMinutes(SlotDuration::MINUTES);
    }

    public function isCanceled(): bool
    {
        return $this->canceledAt !== null;
    }

    public function isCancelable(CarbonImmutable $now): bool
    {
        return ! $this->isCanceled() && $this->startsAt->greaterThan($now);
    }

    public function cancel(CarbonImmutable $now): void
    {
        if ($this->isCanceled()) {
            return;
        }

        if (! $this->isCancelable($now)) {
            throw BookingConflict::alreadyStarted();
        }

        $this->canceledAt = $now;
    }
}
