<?php

declare(strict_types=1);

namespace App\Domains\Integration\Infrastructure\Persistence;

use App\Domains\Integration\Domain\WebhookDelivery\WebhookDeliveryStatus;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

/**
 * @property string $id
 * @property string $booking_id
 * @property string $event
 * @property array<string, mixed> $payload
 * @property WebhookDeliveryStatus $status
 * @property int $attempts
 * @property string|null $last_error
 * @property CarbonImmutable|null $delivered_at
 * @property CarbonImmutable $created_at
 */
#[Table('webhook_deliveries')]
#[Fillable(['id', 'booking_id', 'event', 'payload', 'status', 'attempts', 'last_error', 'delivered_at', 'created_at'])]
final class WebhookDeliveryRecord extends Model
{
    use HasUuids;

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'payload' => 'array',
            'status' => WebhookDeliveryStatus::class,
            'attempts' => 'integer',
            'delivered_at' => 'immutable_datetime',
            'created_at' => 'immutable_datetime',
        ];
    }
}
