<?php

declare(strict_types=1);

namespace App\Domains\Integration\Infrastructure\Listener;

use App\Domains\Integration\Application\Webhook\QueueBookingCreatedWebhookAction;
use App\Domains\Scheduling\Application\Contract\Event\BookingCreated;

final readonly class QueueWebhookOnBookingCreated
{
    public function __construct(private QueueBookingCreatedWebhookAction $queueWebhook) {}

    public function handle(BookingCreated $event): void
    {
        $this->queueWebhook->handle($event);
    }
}
