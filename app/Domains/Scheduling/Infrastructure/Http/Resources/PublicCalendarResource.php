<?php

declare(strict_types=1);

namespace App\Domains\Scheduling\Infrastructure\Http\Resources;

use App\Domains\Scheduling\Application\Query\PublicCalendarView;
use App\Domains\Scheduling\Application\Query\SlotView;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @property PublicCalendarView $resource */
final class PublicCalendarResource extends JsonResource
{
    /** @return array<string, mixed> */
    public function toArray(Request $request): array
    {
        $calendar = $this->resource;

        return [
            'token' => $calendar->token,
            'title' => $calendar->title,
            'owner_name' => $calendar->ownerName,
            'timezone' => $calendar->timeZone,
            'format' => $calendar->format,
            'capacity' => $calendar->capacity,
            'days' => array_map($this->day(...), array_keys($calendar->slotsByDate), $calendar->slotsByDate),
        ];
    }

    /**
     * @param  list<SlotView>  $slots
     * @return array{date: string, slots: list<array{starts_at: string, free_seats: int}>}
     */
    private function day(string $date, array $slots): array
    {
        return [
            'date' => $date,
            'slots' => array_map(fn (SlotView $slot): array => [
                'starts_at' => $slot->startsAt->toIso8601String(),
                'free_seats' => $slot->freeSeats,
            ], $slots),
        ];
    }
}
