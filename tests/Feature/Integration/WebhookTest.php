<?php

declare(strict_types=1);

use App\Domains\Integration\Application\Port\WebhookNotAccepted;
use App\Domains\Integration\Application\Webhook\DeliverWebhookAction;
use App\Domains\Integration\Application\Webhook\GiveUpWebhookAction;
use App\Domains\Integration\Domain\WebhookDelivery\WebhookDelivery;
use App\Domains\Integration\Domain\WebhookDelivery\WebhookDeliveryId;
use App\Domains\Integration\Domain\WebhookDelivery\WebhookDeliveryRepository;
use App\Domains\Integration\Domain\WebhookDelivery\WebhookDeliveryStatus;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;

use function Pest\Laravel\assertDatabaseCount;

function onlyDelivery(): WebhookDelivery
{
    $id = DB::table('webhook_deliveries')->sole()->id;

    return app(WebhookDeliveryRepository::class)->get(WebhookDeliveryId::fromString($id));
}

it('ставит вебхук в очередь вместе с записью', function (): void {
    $client = registeredUser();
    $bookingId = book($client, publishedCalendar())->json('id');

    $delivery = onlyDelivery();

    expect($delivery->bookingId)->toBe($bookingId)
        ->and($delivery->status)->toBe(WebhookDeliveryStatus::Pending)
        ->and($delivery->payload['client']['phone'])->toBe($client->phone->toString())
        ->and($delivery->payload['starts_at'])->toBe('2026-12-28T07:00:00+00:00')
        ->and($delivery->payload['ends_at'])->toBe('2026-12-28T08:00:00+00:00');
    assertDatabaseCount('jobs', 1);
});

it('не оставляет вебхук, если запись не сохранилась', function (): void {
    $calendar = publishedCalendar();
    $client = registeredUser();

    try {
        DB::transaction(function () use ($calendar, $client): void {
            book($client, $calendar)->assertCreated();

            throw new RuntimeException('Сбой после записи');
        });
    } catch (RuntimeException) {
        assertDatabaseCount('bookings', 0);
    }

    assertDatabaseCount('webhook_deliveries', 0);
    assertDatabaseCount('jobs', 0);
});

it('отправляет подписанный вебхук один раз', function (): void {
    Http::fake(['crm.test/*' => Http::response(status: 204)]);
    book(registeredUser(), publishedCalendar())->assertCreated();
    $deliveryId = onlyDelivery()->id;

    app(DeliverWebhookAction::class)->handle($deliveryId);
    app(DeliverWebhookAction::class)->handle($deliveryId);

    expect(onlyDelivery()->status)->toBe(WebhookDeliveryStatus::Delivered)
        ->and(onlyDelivery()->attempts)->toBe(1);
    Http::assertSentCount(1);
    Http::assertSent(function (Request $request) use ($deliveryId): bool {
        $signedContent = $request->header('X-Webhook-Timestamp')[0].'.'.$request->body();

        return $request->url() === 'https://crm.test/webhooks'
            && $request['id'] === $deliveryId->toString()
            && $request->header('X-Webhook-Signature')[0] === 'sha256='.hash_hmac('sha256', $signedContent, 'test-secret');
    });
});

it('сохраняет запись и ошибку, если внешняя система не приняла вебхук', function (int $status): void {
    Http::fake(['crm.test/*' => Http::response(status: $status)]);
    $calendar = publishedCalendar();
    book(registeredUser(), $calendar)->assertCreated();
    $deliveryId = onlyDelivery()->id;

    expect(fn () => app(DeliverWebhookAction::class)->handle($deliveryId))->toThrow(WebhookNotAccepted::class);

    expect(onlyDelivery()->status)->toBe(WebhookDeliveryStatus::Pending)
        ->and(onlyDelivery()->attempts)->toBe(1)
        ->and(onlyDelivery()->lastError)->toContain((string) $status)
        ->and(activeBookings($calendar))->toHaveCount(1);
})->with(['сбой' => 503, 'перенаправление' => 302]);

it('помечает доставку неудачной, когда попытки закончились', function (): void {
    book(registeredUser(), publishedCalendar())->assertCreated();

    app(GiveUpWebhookAction::class)->handle(onlyDelivery()->id);

    expect(onlyDelivery()->status)->toBe(WebhookDeliveryStatus::Failed);
});
