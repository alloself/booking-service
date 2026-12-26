<?php

declare(strict_types=1);

use function Pest\Laravel\get;

it('узнаёт HTTPS от прокси, но не верит присланному адресу клиента', function (): void {
    get('/up', ['X-Forwarded-Proto' => 'https', 'X-Forwarded-For' => '1.2.3.4'])->assertOk();

    expect(request()->isSecure())->toBeTrue()
        ->and(request()->ip())->toBe('127.0.0.1');
});
