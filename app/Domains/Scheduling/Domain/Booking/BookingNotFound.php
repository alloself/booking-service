<?php

declare(strict_types=1);

namespace App\Domains\Scheduling\Domain\Booking;

use App\Domains\SharedKernel\Domain\Error\NotFoundError;

final class BookingNotFound extends NotFoundError
{
    public function __construct()
    {
        parent::__construct('booking_not_found');
    }
}
