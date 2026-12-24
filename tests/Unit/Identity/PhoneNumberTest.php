<?php

declare(strict_types=1);

use App\Domains\Identity\Domain\User\InvalidPhoneNumber;
use App\Domains\Identity\Domain\User\PhoneNumber;

it('приводит номер к единому виду', function (string $input, string $expected): void {
    expect(PhoneNumber::fromString($input)->toString())->toBe($expected);
})->with([
    ['8 (999) 123-45-67', '+79991234567'],
    ['+7 999 123 45 67', '+79991234567'],
    ['79991234567', '+79991234567'],
    ['9991234567', '+79991234567'],
    ['+375 29 123-45-67', '+375291234567'],
]);

it('отклоняет неверный номер', function (string $input): void {
    PhoneNumber::fromString($input);
})->with(['12345', '+7 999 123 45 6', '+7 999 123 45 678', '+0 999 123 45 67', 'телефон', ''])->throws(InvalidPhoneNumber::class);
