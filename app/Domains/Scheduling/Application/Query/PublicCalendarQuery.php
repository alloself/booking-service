<?php

declare(strict_types=1);

namespace App\Domains\Scheduling\Application\Query;

use App\Domains\Identity\Application\Contract\UserDirectory;
use App\Domains\Scheduling\Domain\Booking\BookingRepository;
use App\Domains\Scheduling\Domain\Calendar\Calendar;
use App\Domains\Scheduling\Domain\Calendar\CalendarRepository;
use App\Domains\Scheduling\Domain\Slot\SlotDuration;
use App\Domains\Scheduling\Domain\Slot\SlotOccupancy;
use App\Domains\Scheduling\Domain\Slot\SlotPlanner;
use App\Domains\SharedKernel\Domain\Clock;

final readonly class PublicCalendarQuery
{
    public function __construct(
        private CalendarRepository $calendars,
        private BookingRepository $bookings,
        private UserDirectory $users,
        private SlotPlanner $slotPlanner,
        private Clock $clock,
    ) {}

    public function get(string $token): PublicCalendarView
    {
        $calendar = $this->calendars->getByToken($token);
        $ownerName = $this->users->get($calendar->ownerId)->fullName;

        return new PublicCalendarView(
            token: $token,
            title: $calendar->titleFor($ownerName),
            ownerName: $ownerName,
            timeZone: $calendar->timeZone,
            format: $calendar->attendance->format->value,
            capacity: $calendar->attendance->capacity,
            slotsByDate: $this->slotsByDate($calendar),
        );
    }

    /** @return array<string, list<SlotView>> */
    private function slotsByDate(Calendar $calendar): array
    {
        $now = $this->clock->now();
        $occupancy = new SlotOccupancy($this->bookings->activeStartingAfter(
            $calendar->id,
            $now->subMinutes(SlotDuration::MINUTES),
        ));
        $slotsByDate = [];

        foreach ($this->slotPlanner->offeredStarts($calendar, $now) as $startsAt) {
            $date = $startsAt->setTimezone($calendar->timeZone)->toDateString();
            $slotsByDate[$date][] = new SlotView(
                $startsAt,
                $occupancy->freeSeats($startsAt, $calendar->attendance->capacity),
            );
        }

        return $slotsByDate;
    }
}
