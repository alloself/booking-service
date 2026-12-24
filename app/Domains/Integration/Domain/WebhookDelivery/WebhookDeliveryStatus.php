<?php

declare(strict_types=1);

namespace App\Domains\Integration\Domain\WebhookDelivery;

enum WebhookDeliveryStatus: string
{
    case Pending = 'pending';
    case Delivered = 'delivered';
    case Failed = 'failed';
}
