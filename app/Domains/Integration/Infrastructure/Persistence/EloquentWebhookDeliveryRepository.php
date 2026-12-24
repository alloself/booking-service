<?php

declare(strict_types=1);

namespace App\Domains\Integration\Infrastructure\Persistence;

use App\Domains\Integration\Domain\WebhookDelivery\WebhookDelivery;
use App\Domains\Integration\Domain\WebhookDelivery\WebhookDeliveryId;
use App\Domains\Integration\Domain\WebhookDelivery\WebhookDeliveryRepository;
use Illuminate\Support\Str;

final class EloquentWebhookDeliveryRepository implements WebhookDeliveryRepository
{
    public function nextIdentity(): WebhookDeliveryId
    {
        return WebhookDeliveryId::fromString((string) Str::uuid7());
    }

    public function get(WebhookDeliveryId $id): WebhookDelivery
    {
        $record = WebhookDeliveryRecord::query()->findOrFail($id->toString());

        return new WebhookDelivery(
            id: WebhookDeliveryId::fromString($record->id),
            bookingId: $record->booking_id,
            event: $record->event,
            payload: $record->payload,
            createdAt: $record->created_at,
            status: $record->status,
            attempts: $record->attempts,
            lastError: $record->last_error,
            deliveredAt: $record->delivered_at,
        );
    }

    public function save(WebhookDelivery $delivery): void
    {
        WebhookDeliveryRecord::query()->updateOrCreate(['id' => $delivery->id->toString()], [
            'booking_id' => $delivery->bookingId,
            'event' => $delivery->event,
            'payload' => $delivery->payload,
            'status' => $delivery->status,
            'attempts' => $delivery->attempts,
            'last_error' => $delivery->lastError,
            'delivered_at' => $delivery->deliveredAt,
            'created_at' => $delivery->createdAt,
        ]);
    }
}
