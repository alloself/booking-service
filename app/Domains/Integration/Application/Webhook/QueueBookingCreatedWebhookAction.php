<?php

declare(strict_types=1);

namespace App\Domains\Integration\Application\Webhook;

use App\Domains\Integration\Application\Port\WebhookQueue;
use App\Domains\Integration\Domain\WebhookDelivery\WebhookDelivery;
use App\Domains\Integration\Domain\WebhookDelivery\WebhookDeliveryRepository;
use App\Domains\Scheduling\Application\Contract\Event\BookingCreated;
use App\Domains\SharedKernel\Domain\Clock;

final readonly class QueueBookingCreatedWebhookAction
{
    private const string EVENT = 'booking.created';

    public function __construct(
        private WebhookDeliveryRepository $deliveries,
        private WebhookQueue $queue,
        private Clock $clock,
    ) {}

    public function handle(BookingCreated $event): void
    {
        $delivery = new WebhookDelivery(
            id: $this->deliveries->nextIdentity(),
            bookingId: $event->bookingId,
            event: self::EVENT,
            payload: $this->payload($event),
            createdAt: $this->clock->now(),
        );

        $this->deliveries->save($delivery);
        $this->queue->push($delivery->id);
    }

    /** @return array<string, mixed> */
    private function payload(BookingCreated $event): array
    {
        return [
            'booking_id' => $event->bookingId,
            'starts_at' => $event->startsAt->toIso8601String(),
            'ends_at' => $event->endsAt->toIso8601String(),
            'timezone' => $event->timeZone,
            'format' => $event->format,
            'calendar' => [
                'token' => $event->calendarToken,
                'title' => $event->calendarTitle,
            ],
            'client' => [
                'first_name' => $event->clientFirstName,
                'last_name' => $event->clientLastName,
                'phone' => $event->clientPhone,
            ],
        ];
    }
}
