<?php

declare(strict_types=1);

namespace App\Domains\Integration\Application\Webhook;

use App\Domains\Integration\Application\Port\WebhookClient;
use App\Domains\Integration\Application\Port\WebhookNotAccepted;
use App\Domains\Integration\Domain\WebhookDelivery\WebhookDeliveryId;
use App\Domains\Integration\Domain\WebhookDelivery\WebhookDeliveryRepository;
use App\Domains\SharedKernel\Domain\Clock;

final readonly class DeliverWebhookAction
{
    public function __construct(
        private WebhookDeliveryRepository $deliveries,
        private WebhookClient $client,
        private Clock $clock,
    ) {}

    public function handle(WebhookDeliveryId $id): void
    {
        $delivery = $this->deliveries->get($id);

        if ($delivery->isDelivered()) {
            return;
        }

        try {
            $this->client->send($delivery);
            $delivery->recordSuccess($this->clock->now());
        } catch (WebhookNotAccepted $exception) {
            $delivery->recordFailure($exception->getMessage());

            throw $exception;
        } finally {
            $this->deliveries->save($delivery);
        }
    }
}
