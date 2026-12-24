<?php

declare(strict_types=1);

namespace App\Domains\Scheduling\Domain\Calendar;

final readonly class WeeklySchedule
{
    /** @param list<WorkingInterval> $intervals */
    private function __construct(public array $intervals) {}

    public static function notConfigured(): self
    {
        return new self([]);
    }

    public static function of(WorkingInterval ...$intervals): self
    {
        if ($intervals === []) {
            throw InvalidSchedule::withoutWorkingDays();
        }

        $sorted = array_values($intervals);
        usort($sorted, fn (WorkingInterval $left, WorkingInterval $right): int => [
            $left->weekday, $left->startsAt->minutes,
        ] <=> [
            $right->weekday, $right->startsAt->minutes,
        ]);

        foreach (array_slice($sorted, 1) as $index => $interval) {
            if ($interval->overlaps($sorted[$index])) {
                throw InvalidSchedule::overlappingIntervals();
            }
        }

        return new self($sorted);
    }

    /** @return list<WorkingInterval> */
    public function on(int $weekday): array
    {
        return array_values(array_filter(
            $this->intervals,
            fn (WorkingInterval $interval): bool => $interval->weekday === $weekday,
        ));
    }
}
