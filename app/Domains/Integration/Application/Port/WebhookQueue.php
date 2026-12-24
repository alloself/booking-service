<?php

declare(strict_types=1);

namespace App\Domains\Integration\Application\Port;

use App\Domains\Integration\Domain\WebhookDelivery\WebhookDeliveryId;

interface WebhookQueue
{
    public function push(WebhookDeliveryId $id): void;
}
