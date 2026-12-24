<?php

declare(strict_types=1);

namespace App\Domains\Scheduling\Infrastructure\Persistence;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int $weekday
 * @property string $starts_at
 * @property string $ends_at
 */
#[Table('schedule_intervals')]
#[Fillable(['weekday', 'starts_at', 'ends_at'])]
final class ScheduleIntervalRecord extends Model
{
    public $timestamps = false;

    /** @return array<string, string> */
    protected function casts(): array
    {
        return ['weekday' => 'integer'];
    }
}
