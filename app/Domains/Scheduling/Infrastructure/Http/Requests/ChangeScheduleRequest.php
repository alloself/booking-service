<?php

declare(strict_types=1);

namespace App\Domains\Scheduling\Infrastructure\Http\Requests;

use App\Domains\Scheduling\Application\Calendar\ChangeSchedule;
use App\Domains\Scheduling\Domain\Calendar\Attendance;
use App\Domains\Scheduling\Domain\Calendar\BookingFormat;
use App\Domains\Scheduling\Domain\Calendar\WeeklySchedule;
use App\Domains\Scheduling\Domain\Calendar\WorkingInterval;
use App\Domains\SharedKernel\Domain\Id\UserId;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

final class ChangeScheduleRequest extends FormRequest
{
    /** @return array<string, list<mixed>> */
    public function rules(): array
    {
        return [
            'format' => ['required', Rule::enum(BookingFormat::class)],
            'capacity' => ['nullable', 'required_if:format,group', 'integer'],
            'intervals' => ['present', 'array', 'list', 'max:56'],
            'intervals.*.weekday' => ['required', 'integer', 'between:1,7'],
            'intervals.*.starts_at' => ['required', 'string'],
            'intervals.*.ends_at' => ['required', 'string'],
            'keep_conflicting_bookings' => ['boolean'],
        ];
    }

    public function command(UserId $ownerId): ChangeSchedule
    {
        /** @var list<array{weekday: int, starts_at: string, ends_at: string}> $intervals */
        $intervals = $this->validated('intervals');

        return new ChangeSchedule(
            ownerId: $ownerId,
            attendance: Attendance::of(BookingFormat::from($this->validated('format')), $this->integer('capacity')),
            schedule: WeeklySchedule::of(...array_map(
                fn (array $interval): WorkingInterval => WorkingInterval::of(
                    (int) $interval['weekday'],
                    $interval['starts_at'],
                    $interval['ends_at'],
                ),
                $intervals,
            )),
            keepsBookingsOutside: $this->boolean('keep_conflicting_bookings'),
        );
    }
}
