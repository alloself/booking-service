<?php

declare(strict_types=1);

namespace App\Domains\Scheduling\Application\Query;

use App\Domains\Scheduling\Domain\Booking\BookingId;
use App\Domains\SharedKernel\Domain\Id\UserId;

interface ClientBookingsQuery
{
    /** @return list<ClientBookingView> */
    public function all(UserId $clientId): array;

    public function get(UserId $clientId, BookingId $bookingId): ClientBookingView;
}
