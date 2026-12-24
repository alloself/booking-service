<?php

declare(strict_types=1);

namespace App\Domains\Integration\Infrastructure;

use App\Domains\Integration\Application\Port\WebhookClient;
use App\Domains\Integration\Application\Port\WebhookQueue;
use App\Domains\Integration\Domain\WebhookDelivery\WebhookDeliveryRepository;
use App\Domains\Integration\Infrastructure\Gateway\HttpWebhookClient;
use App\Domains\Integration\Infrastructure\Jobs\LaravelWebhookQueue;
use App\Domains\Integration\Infrastructure\Listener\QueueWebhookOnBookingCreated;
use App\Domains\Integration\Infrastructure\Persistence\EloquentWebhookDeliveryRepository;
use App\Domains\Scheduling\Application\Contract\Event\BookingCreated;
use Illuminate\Http\Client\Factory;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\ServiceProvider;

final class IntegrationServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(WebhookDeliveryRepository::class, EloquentWebhookDeliveryRepository::class);
        $this->app->bind(WebhookQueue::class, LaravelWebhookQueue::class);
        $this->app->bind(WebhookClient::class, fn (): HttpWebhookClient => new HttpWebhookClient(
            $this->app->make(Factory::class),
            (string) config('booking.webhook.url'),
            (string) config('booking.webhook.secret'),
        ));
    }

    public function boot(): void
    {
        if (config('booking.webhook.url')) {
            Event::listen(BookingCreated::class, QueueWebhookOnBookingCreated::class);
        }
    }
}
