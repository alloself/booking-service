<?php

declare(strict_types=1);

namespace App\Domains\Scheduling\Domain\Calendar;

use App\Domains\SharedKernel\Domain\Error\FieldValidationError;

final class InvalidSchedule extends FieldValidationError
{
    private function __construct(string $errorCode)
    {
        parent::__construct('intervals', $errorCode);
    }

    public static function withoutWorkingDays(): self
    {
        return new self('schedule_without_working_days');
    }

    public static function unknownWeekday(): self
    {
        return new self('unknown_weekday');
    }

    public static function timeOutsideGrid(): self
    {
        return new self('time_outside_grid');
    }

    public static function intervalTooShort(): self
    {
        return new self('interval_too_short');
    }

    public static function overlappingIntervals(): self
    {
        return new self('overlapping_intervals');
    }
}
