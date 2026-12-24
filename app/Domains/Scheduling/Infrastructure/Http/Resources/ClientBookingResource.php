<?php

declare(strict_types=1);

namespace App\Domains\Scheduling\Infrastructure\Http\Resources;

use App\Domains\Scheduling\Application\Query\ClientBookingView;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @property ClientBookingView $resource */
final class ClientBookingResource extends JsonResource
{
    /** @return array<string, mixed> */
    public function toArray(Request $request): array
    {
        $booking = $this->resource;

        return [
            'id' => $booking->id,
            'starts_at' => $booking->startsAt->toIso8601String(),
            'is_canceled' => $booking->isCanceled,
            'is_cancelable' => $booking->isCancelable,
            'calendar' => [
                'token' => $booking->calendarToken,
                'title' => $booking->calendarTitle,
                'timezone' => $booking->timeZone,
            ],
        ];
    }
}
