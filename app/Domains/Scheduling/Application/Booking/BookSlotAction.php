<?php

declare(strict_types=1);

namespace App\Domains\Scheduling\Application\Booking;

use App\Domains\Identity\Application\Contract\UserDirectory;
use App\Domains\Scheduling\Application\Contract\Event\BookingCreated;
use App\Domains\Scheduling\Domain\Booking\Booking;
use App\Domains\Scheduling\Domain\Booking\BookingConflict;
use App\Domains\Scheduling\Domain\Booking\BookingId;
use App\Domains\Scheduling\Domain\Booking\BookingRepository;
use App\Domains\Scheduling\Domain\Calendar\Calendar;
use App\Domains\Scheduling\Domain\Calendar\CalendarRepository;
use App\Domains\Scheduling\Domain\Slot\SlotDuration;
use App\Domains\Scheduling\Domain\Slot\SlotOccupancy;
use App\Domains\Scheduling\Domain\Slot\SlotPlanner;
use App\Domains\SharedKernel\Application\Event\EventPublisher;
use App\Domains\SharedKernel\Application\Transaction\TransactionRunner;
use App\Domains\SharedKernel\Domain\Clock;
use App\Domains\SharedKernel\Domain\Id\UserId;
use Carbon\CarbonImmutable;

final readonly class BookSlotAction
{
    public function __construct(
        private CalendarRepository $calendars,
        private BookingRepository $bookings,
        private UserDirectory $users,
        private SlotPlanner $slotPlanner,
        private TransactionRunner $transactions,
        private EventPublisher $events,
        private Clock $clock,
    ) {}

    public function handle(UserId $clientId, string $calendarToken, CarbonImmutable $startsAt): BookingId
    {
        return $this->transactions->run(function () use ($clientId, $calendarToken, $startsAt): BookingId {
            $calendar = $this->calendars->getByTokenForUpdate($calendarToken);
            $booking = $this->book($clientId, $calendar, $startsAt);

            $this->bookings->save($booking);
            $this->events->publish($this->bookingCreated($booking, $calendar, $calendarToken));

            return $booking->id;
        });
    }

    private function book(UserId $clientId, Calendar $calendar, CarbonImmutable $startsAt): Booking
    {
        if (! $this->slotPlanner->offers($calendar, $startsAt, $this->clock->now())) {
            throw BookingConflict::slotNotOffered();
        }

        $occupancy = new SlotOccupancy($this->bookings->activeStartingAfter(
            $calendar->id,
            $startsAt->subMinutes(SlotDuration::MINUTES),
            $startsAt->addMinutes(SlotDuration::MINUTES),
        ));

        if ($occupancy->isBookedBy($clientId, $startsAt)) {
            throw BookingConflict::alreadyBooked();
        }

        return new Booking(
            $this->bookings->nextIdentity(),
            $calendar->id,
            $clientId,
            $startsAt,
            $occupancy->firstFreeSeat($startsAt, $calendar->attendance->capacity) ?? throw BookingConflict::slotFull(),
        );
    }

    private function bookingCreated(Booking $booking, Calendar $calendar, string $calendarToken): BookingCreated
    {
        $client = $this->users->get($booking->clientId);

        return new BookingCreated(
            bookingId: $booking->id->toString(),
            startsAt: $booking->startsAt,
            endsAt: $booking->endsAt(),
            calendarToken: $calendarToken,
            calendarTitle: $calendar->titleFor($this->users->get($calendar->ownerId)->fullName),
            timeZone: $calendar->timeZone,
            format: $calendar->attendance->format->value,
            clientFirstName: $client->firstName,
            clientLastName: $client->lastName,
            clientPhone: $client->phone,
        );
    }
}
