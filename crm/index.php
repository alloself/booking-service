<?php

declare(strict_types=1);

const MAX_BODY_BYTES = 64 * 1024;
const MAX_AGE_SECONDS = 300;
const MAX_STORED_EVENTS = 200;

function setting(string $name): string
{
    return (string) (getenv($name) ?: ($_SERVER[$name] ?? $_SERVER["REDIRECT_{$name}"] ?? ''));
}

function storagePath(): string
{
    return setting('CRM_STORAGE') ?: sys_get_temp_dir().'/crm-events.json';
}

/** @return array<string, array{event: array<string, mixed>, received_at: string}> */
function storedEvents(): array
{
    $content = is_file(storagePath()) ? (string) file_get_contents(storagePath()) : '';

    return json_decode($content, true) ?: [];
}

/** @param array<string, mixed> $event */
function store(array $event): void
{
    $lock = fopen(storagePath().'.lock', 'c');
    flock($lock, LOCK_EX);

    $events = storedEvents();
    $events[$event['id']] ??= ['event' => $event, 'received_at' => gmdate(DATE_ATOM)];
    $latestEvents = array_slice($events, -MAX_STORED_EVENTS, preserve_keys: true);
    file_put_contents(storagePath(), json_encode($latestEvents, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR), LOCK_EX);

    fclose($lock);
}

function isSignatureValid(string $body): bool
{
    $secret = setting('WEBHOOK_SECRET');
    $timestamp = $_SERVER['HTTP_X_WEBHOOK_TIMESTAMP'] ?? '';
    $expected = 'sha256='.hash_hmac('sha256', "{$timestamp}.{$body}", $secret);
    $isFresh = abs(time() - (int) $timestamp) <= MAX_AGE_SECONDS;

    return $secret !== '' && $isFresh && hash_equals($expected, $_SERVER['HTTP_X_WEBHOOK_SIGNATURE'] ?? '');
}

function receiveWebhook(): int
{
    $body = (string) file_get_contents('php://input', length: MAX_BODY_BYTES + 1);

    if (strlen($body) > MAX_BODY_BYTES) {
        return 413;
    }

    if (! isSignatureValid($body)) {
        return 401;
    }

    store(json_decode($body, true, flags: JSON_THROW_ON_ERROR));

    return 204;
}

function escape(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES);
}

function formatTime(string $value, string $timeZone): string
{
    return (new DateTimeImmutable($value))->setTimezone(new DateTimeZone($timeZone))->format('d.m.Y H:i');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    http_response_code(receiveWebhook());
    exit;
}

$events = array_reverse(storedEvents());
header('Content-Type: text/html; charset=utf-8');
?>
<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width">
    <meta name="robots" content="noindex">
    <meta http-equiv="refresh" content="5">
    <title>Внешняя CRM (имитация)</title>
    <style>
        body { max-width: 760px; margin: 0 auto; padding: 24px 16px; font: 16px/1.5 system-ui, sans-serif; color: #1f2937; }
        article { margin: 16px 0; padding: 16px; border: 1px solid #d1d5db; border-radius: 8px; }
        h2 { margin: 0; font-size: 18px; }
        p { margin: 4px 0; }
        .meta { color: #6b7280; font-size: 14px; }
        pre { overflow: auto; padding: 12px; background: #f3f4f6; border-radius: 6px; font-size: 13px; }
    </style>
</head>
<body>
    <h1>Внешняя CRM (имитация)</h1>
    <p>Принято вебхуков: <?= count($events) ?>. Страница обновляется каждые 5 секунд.</p>
    <?php if ($events === []) { ?>
        <p>Пока пусто. Создайте запись в сервисе.</p>
    <?php } ?>
    <?php foreach ($events as ['event' => $event, 'received_at' => $receivedAt]) { ?>
        <?php ['client' => $client, 'calendar' => $calendar, 'starts_at' => $startsAt, 'timezone' => $timeZone] = $event['data']; ?>
        <article>
            <h2><?= escape("{$client['first_name']} {$client['last_name']}, {$client['phone']}") ?></h2>
            <p><?= escape("{$calendar['title']}: ".formatTime($startsAt, $timeZone)." ({$timeZone})") ?></p>
            <p class="meta">Принято <?= escape($receivedAt) ?>, подпись верна</p>
            <details>
                <summary>Тело запроса</summary>
                <pre><?= escape((string) json_encode($event, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT)) ?></pre>
            </details>
        </article>
    <?php } ?>
</body>
</html>
