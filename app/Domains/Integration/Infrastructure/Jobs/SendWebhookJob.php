<?php

declare(strict_types=1);

namespace App\Domains\Integration\Infrastructure\Jobs;

use App\Domains\Integration\Application\Webhook\DeliverWebhookAction;
use App\Domains\Integration\Application\Webhook\GiveUpWebhookAction;
use App\Domains\Integration\Domain\WebhookDelivery\WebhookDeliveryId;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

final class SendWebhookJob implements ShouldQueue
{
    use Queueable;

    public int $tries = 8;

    public int $timeout = 20;

    public function __construct(private readonly string $deliveryId) {}

    /** @return list<int> */
    public function backoff(): array
    {
        return [5, 15, 30, 60, 300, 1800, 3600];
    }

    public function handle(DeliverWebhookAction $deliverWebhook): void
    {
        $deliverWebhook->handle(WebhookDeliveryId::fromString($this->deliveryId));
    }

    public function failed(): void
    {
        app(GiveUpWebhookAction::class)->handle(WebhookDeliveryId::fromString($this->deliveryId));
    }
}
