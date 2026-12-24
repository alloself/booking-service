<?php

declare(strict_types=1);

namespace App\Domains\Integration\Application\Port;

use App\Domains\Integration\Domain\WebhookDelivery\WebhookDelivery;

interface WebhookClient
{
    /** @throws WebhookNotAccepted */
    public function send(WebhookDelivery $delivery): void;
}
