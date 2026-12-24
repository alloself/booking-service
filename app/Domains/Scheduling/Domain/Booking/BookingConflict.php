<?php

declare(strict_types=1);

namespace App\Domains\Scheduling\Domain\Booking;

use App\Domains\SharedKernel\Domain\Error\ConflictError;

final class BookingConflict extends ConflictError
{
    public static function slotNotOffered(): self
    {
        return new self('slot_not_offered');
    }

    public static function slotFull(): self
    {
        return new self('slot_full');
    }

    public static function alreadyBooked(): self
    {
        return new self('already_booked');
    }

    public static function alreadyStarted(): self
    {
        return new self('booking_already_started');
    }
}
