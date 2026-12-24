<?php

declare(strict_types=1);

namespace App\Domains\Scheduling\Infrastructure\Persistence;

use App\Domains\Scheduling\Domain\Calendar\BookingFormat;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property string $id
 * @property string $user_id
 * @property string|null $token
 * @property string|null $business_name
 * @property string $timezone
 * @property BookingFormat $format
 * @property int $capacity
 * @property Collection<int, ScheduleIntervalRecord> $intervals
 */
#[Table('calendars')]
#[Fillable(['id', 'user_id', 'token', 'business_name', 'timezone', 'format', 'capacity'])]
final class CalendarRecord extends Model
{
    use HasUuids;

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'format' => BookingFormat::class,
            'capacity' => 'integer',
        ];
    }

    /** @return HasMany<ScheduleIntervalRecord, $this> */
    public function intervals(): HasMany
    {
        return $this->hasMany(ScheduleIntervalRecord::class, 'calendar_id');
    }
}
