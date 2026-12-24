<?php

declare(strict_types=1);

namespace App\Domains\Scheduling\Infrastructure\Persistence;

use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property string $id
 * @property string $calendar_id
 * @property string $user_id
 * @property CarbonImmutable $starts_at
 * @property int $seat
 * @property CarbonImmutable|null $canceled_at
 * @property CalendarRecord $calendar
 */
#[Table('bookings')]
#[Fillable(['id', 'calendar_id', 'user_id', 'starts_at', 'seat', 'canceled_at'])]
final class BookingRecord extends Model
{
    use HasUuids;

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'starts_at' => 'immutable_datetime',
            'canceled_at' => 'immutable_datetime',
            'seat' => 'integer',
        ];
    }

    /** @return BelongsTo<CalendarRecord, $this> */
    public function calendar(): BelongsTo
    {
        return $this->belongsTo(CalendarRecord::class, 'calendar_id');
    }
}
