<?php

declare(strict_types=1);

namespace App\Domains\Scheduling\Domain\Calendar;

use App\Domains\SharedKernel\Domain\Id\UserId;

final class Calendar
{
    public function __construct(
        public readonly CalendarId $id,
        public readonly UserId $ownerId,
        public readonly ?string $businessName,
        public readonly string $timeZone,
        public private(set) Attendance $attendance,
        public private(set) WeeklySchedule $schedule,
        public private(set) ?string $token,
    ) {}

    public static function open(CalendarId $id, UserId $ownerId, ?string $businessName, string $timeZone): self
    {
        return new self(
            $id,
            $ownerId,
            $businessName,
            $timeZone,
            Attendance::individual(),
            WeeklySchedule::notConfigured(),
            token: null,
        );
    }

    public function changeSchedule(Attendance $attendance, WeeklySchedule $schedule, string $tokenForFirstPublication): void
    {
        $this->attendance = $attendance;
        $this->schedule = $schedule;
        $this->token ??= $tokenForFirstPublication;
    }

    public function titleFor(string $ownerName): string
    {
        return $this->businessName ?? $ownerName;
    }
}
