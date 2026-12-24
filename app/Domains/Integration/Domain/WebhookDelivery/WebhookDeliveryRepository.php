<?php

declare(strict_types=1);

namespace App\Domains\Integration\Domain\WebhookDelivery;

interface WebhookDeliveryRepository
{
    public function nextIdentity(): WebhookDeliveryId;

    public function get(WebhookDeliveryId $id): WebhookDelivery;

    public function save(WebhookDelivery $delivery): void;
}
