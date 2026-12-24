<?php

declare(strict_types=1);

namespace App\Domains\Integration\Infrastructure\Jobs;

use App\Domains\Integration\Application\Port\WebhookQueue;
use App\Domains\Integration\Domain\WebhookDelivery\WebhookDeliveryId;
use Illuminate\Contracts\Bus\Dispatcher;

final readonly class LaravelWebhookQueue implements WebhookQueue
{
    public function __construct(private Dispatcher $dispatcher) {}

    public function push(WebhookDeliveryId $id): void
    {
        $this->dispatcher->dispatch(new SendWebhookJob($id->toString()));
    }
}
