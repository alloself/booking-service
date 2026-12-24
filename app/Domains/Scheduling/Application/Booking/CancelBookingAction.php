<?php

declare(strict_types=1);

namespace App\Domains\Scheduling\Application\Booking;

use App\Domains\Scheduling\Domain\Booking\BookingId;
use App\Domains\Scheduling\Domain\Booking\BookingRepository;
use App\Domains\SharedKernel\Domain\Clock;
use App\Domains\SharedKernel\Domain\Id\UserId;

final readonly class CancelBookingAction
{
    public function __construct(
        private BookingRepository $bookings,
        private Clock $clock,
    ) {}

    public function handle(UserId $clientId, BookingId $bookingId): void
    {
        $booking = $this->bookings->getOfClient($bookingId, $clientId);
        $booking->cancel($this->clock->now());
        $this->bookings->save($booking);
    }
}
