<?php

declare(strict_types=1);

namespace App\Domains\Integration\Domain\WebhookDelivery;

use Carbon\CarbonImmutable;

final class WebhookDelivery
{
    /** @param array<string, mixed> $payload */
    public function __construct(
        public readonly WebhookDeliveryId $id,
        public readonly string $bookingId,
        public readonly string $event,
        public readonly array $payload,
        public readonly CarbonImmutable $createdAt,
        public private(set) WebhookDeliveryStatus $status = WebhookDeliveryStatus::Pending,
        public private(set) int $attempts = 0,
        public private(set) ?string $lastError = null,
        public private(set) ?CarbonImmutable $deliveredAt = null,
    ) {}

    public function isDelivered(): bool
    {
        return $this->status === WebhookDeliveryStatus::Delivered;
    }

    public function recordSuccess(CarbonImmutable $deliveredAt): void
    {
        $this->attempts++;
        $this->status = WebhookDeliveryStatus::Delivered;
        $this->deliveredAt = $deliveredAt;
        $this->lastError = null;
    }

    public function recordFailure(string $error): void
    {
        $this->attempts++;
        $this->lastError = $error;
    }

    public function giveUp(): void
    {
        $this->status = WebhookDeliveryStatus::Failed;
    }
}
