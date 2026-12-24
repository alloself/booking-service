<?php

declare(strict_types=1);

namespace App\Domains\Integration\Application\Webhook;

use App\Domains\Integration\Domain\WebhookDelivery\WebhookDeliveryId;
use App\Domains\Integration\Domain\WebhookDelivery\WebhookDeliveryRepository;

final readonly class GiveUpWebhookAction
{
    public function __construct(private WebhookDeliveryRepository $deliveries) {}

    public function handle(WebhookDeliveryId $id): void
    {
        $delivery = $this->deliveries->get($id);
        $delivery->giveUp();
        $this->deliveries->save($delivery);
    }
}
