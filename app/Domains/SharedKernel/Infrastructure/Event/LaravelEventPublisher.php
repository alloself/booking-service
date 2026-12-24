<?php

declare(strict_types=1);

namespace App\Domains\SharedKernel\Infrastructure\Event;

use App\Domains\SharedKernel\Application\Event\EventPublisher;
use Illuminate\Contracts\Events\Dispatcher;

final readonly class LaravelEventPublisher implements EventPublisher
{
    public function __construct(private Dispatcher $dispatcher) {}

    public function publish(object $event): void
    {
        $this->dispatcher->dispatch($event);
    }
}
