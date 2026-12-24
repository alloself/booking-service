<?php

declare(strict_types=1);

namespace App\Domains\SharedKernel\Application\Event;

interface EventPublisher
{
    public function publish(object $event): void;
}
