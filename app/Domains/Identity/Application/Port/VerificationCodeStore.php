<?php

declare(strict_types=1);

namespace App\Domains\Identity\Application\Port;

use App\Domains\Identity\Domain\User\PhoneNumber;

interface VerificationCodeStore
{
    public function remember(PhoneNumber $phone, string $code, int $ttlSeconds): void;

    public function find(PhoneNumber $phone): ?string;

    public function forget(PhoneNumber $phone): void;

    public function failedAttempts(PhoneNumber $phone): int;

    public function recordFailedAttempt(PhoneNumber $phone, int $ttlSeconds): void;
}
