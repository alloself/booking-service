<?php

declare(strict_types=1);

namespace App\Domains\Scheduling\Infrastructure\Http\Resources;

use App\Domains\Scheduling\Application\Query\OwnCalendarView;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @property OwnCalendarView|null $resource */
final class OwnCalendarResource extends JsonResource
{
    /** @return array<string, mixed> */
    public function toArray(Request $request): array
    {
        $calendar = $this->resource;

        return [
            'calendar' => $calendar === null ? null : [
                'token' => $calendar->token,
                'title' => $calendar->title,
                'timezone' => $calendar->timeZone,
                'format' => $calendar->format,
                'capacity' => $calendar->capacity,
                'intervals' => $calendar->intervals,
            ],
        ];
    }
}
