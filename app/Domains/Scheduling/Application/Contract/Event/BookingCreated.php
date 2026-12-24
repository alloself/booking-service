<?php

declare(strict_types=1);

namespace App\Domains\Scheduling\Application\Contract\Event;

use Carbon\CarbonImmutable;

final readonly class BookingCreated
{
    public function __construct(
        public string $bookingId,
        public CarbonImmutable $startsAt,
        public CarbonImmutable $endsAt,
        public string $calendarToken,
        public string $calendarTitle,
        public string $timeZone,
        public string $format,
        public string $clientFirstName,
        public string $clientLastName,
        public string $clientPhone,
    ) {}
}
