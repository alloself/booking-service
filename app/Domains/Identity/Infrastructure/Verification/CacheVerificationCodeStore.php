<?php

declare(strict_types=1);

namespace App\Domains\Identity\Infrastructure\Verification;

use App\Domains\Identity\Application\Port\VerificationCodeStore;
use App\Domains\Identity\Domain\User\PhoneNumber;
use Illuminate\Cache\RateLimiter;
use Illuminate\Contracts\Cache\Repository;

final readonly class CacheVerificationCodeStore implements VerificationCodeStore
{
    public function __construct(
        private Repository $cache,
        private RateLimiter $rateLimiter,
    ) {}

    public function remember(PhoneNumber $phone, string $code, int $ttlSeconds): void
    {
        $this->cache->put($this->codeKey($phone), $code, $ttlSeconds);
    }

    public function find(PhoneNumber $phone): ?string
    {
        $code = $this->cache->get($this->codeKey($phone));

        return is_string($code) ? $code : null;
    }

    public function forget(PhoneNumber $phone): void
    {
        $this->cache->forget($this->codeKey($phone));
        $this->rateLimiter->clear($this->attemptsKey($phone));
    }

    public function failedAttempts(PhoneNumber $phone): int
    {
        return (int) $this->rateLimiter->attempts($this->attemptsKey($phone));
    }

    public function recordFailedAttempt(PhoneNumber $phone, int $ttlSeconds): void
    {
        $this->rateLimiter->hit($this->attemptsKey($phone), $ttlSeconds);
    }

    private function codeKey(PhoneNumber $phone): string
    {
        return 'phone-code:'.$phone->toString();
    }

    private function attemptsKey(PhoneNumber $phone): string
    {
        return 'phone-code-attempts:'.$phone->toString();
    }
}
