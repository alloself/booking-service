<?php

declare(strict_types=1);

namespace App\Domains\Integration\Infrastructure\Gateway;

use App\Domains\Integration\Application\Port\WebhookClient;
use App\Domains\Integration\Application\Port\WebhookNotAccepted;
use App\Domains\Integration\Domain\WebhookDelivery\WebhookDelivery;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\Factory;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Str;

final readonly class HttpWebhookClient implements WebhookClient
{
    private const int MAX_ERROR_LENGTH = 500;

    public function __construct(
        private Factory $http,
        private string $url,
        private string $secret,
    ) {}

    public function send(WebhookDelivery $delivery): void
    {
        $timestamp = (string) now()->getTimestamp();
        $body = $this->body($delivery);

        try {
            $this->http
                ->connectTimeout(3)
                ->timeout(10)
                ->withoutRedirecting()
                ->withHeaders([
                    'X-Webhook-Id' => $delivery->id->toString(),
                    'X-Webhook-Timestamp' => $timestamp,
                    'X-Webhook-Signature' => 'sha256='.hash_hmac('sha256', $timestamp.'.'.$body, $this->secret),
                ])
                ->withBody($body, 'application/json')
                ->post($this->url)
                ->throwUnlessStatus(fn (int $status): bool => $status >= 200 && $status < 300);
        } catch (ConnectionException|RequestException $exception) {
            throw new WebhookNotAccepted(
                Str::limit($exception->getMessage(), self::MAX_ERROR_LENGTH),
                previous: $exception,
            );
        }
    }

    private function body(WebhookDelivery $delivery): string
    {
        return json_encode([
            'id' => $delivery->id->toString(),
            'event' => $delivery->event,
            'created_at' => $delivery->createdAt->toIso8601String(),
            'data' => $delivery->payload,
        ], JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    }
}
