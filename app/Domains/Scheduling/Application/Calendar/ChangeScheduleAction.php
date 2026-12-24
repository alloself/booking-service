<?php

declare(strict_types=1);

namespace App\Domains\Scheduling\Application\Calendar;

use App\Domains\Scheduling\Application\Port\CalendarTokenGenerator;
use App\Domains\Scheduling\Domain\Booking\BookingRepository;
use App\Domains\Scheduling\Domain\Calendar\Calendar;
use App\Domains\Scheduling\Domain\Calendar\CalendarRepository;
use App\Domains\Scheduling\Domain\Slot\SlotOccupancy;
use App\Domains\Scheduling\Domain\Slot\SlotPlanner;
use App\Domains\SharedKernel\Application\Transaction\TransactionRunner;
use App\Domains\SharedKernel\Domain\Clock;

final readonly class ChangeScheduleAction
{
    public function __construct(
        private CalendarRepository $calendars,
        private BookingRepository $bookings,
        private CalendarTokenGenerator $tokens,
        private SlotPlanner $slotPlanner,
        private TransactionRunner $transactions,
        private Clock $clock,
    ) {}

    public function handle(ChangeSchedule $command): void
    {
        $this->transactions->run(function () use ($command): void {
            $calendar = $this->calendars->getByOwnerForUpdate($command->ownerId);
            $calendar->changeSchedule($command->attendance, $command->schedule, $this->tokens->generate());
            $bookingsOutside = $this->countBookingsOutside($calendar);

            if ($bookingsOutside > 0 && ! $command->keepsBookingsOutside) {
                throw new BookingsOutsideSchedule($bookingsOutside);
            }

            $this->calendars->save($calendar);
        });
    }

    private function countBookingsOutside(Calendar $calendar): int
    {
        $now = $this->clock->now();
        $occupancy = new SlotOccupancy($this->bookings->activeStartingAfter($calendar->id, $now));

        return $occupancy->countOutside(
            $this->slotPlanner->offeredStarts($calendar, $now),
            $calendar->attendance->capacity,
        );
    }
}
