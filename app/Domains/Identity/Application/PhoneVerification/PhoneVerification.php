<?php

declare(strict_types=1);

namespace App\Domains\Identity\Application\PhoneVerification;

use App\Domains\Identity\Application\Port\VerificationCodeSender;
use App\Domains\Identity\Application\Port\VerificationCodeStore;
use App\Domains\Identity\Domain\User\PhoneNumber;

final readonly class PhoneVerification
{
    private const int CODE_TTL_SECONDS = 300;

    private const int MAX_FAILED_ATTEMPTS = 5;

    public function __construct(
        private VerificationCodeSender $sender,
        private VerificationCodeStore $store,
    ) {}

    public function sendCode(PhoneNumber $phone): void
    {
        $this->store->remember($phone, $this->sender->send($phone), self::CODE_TTL_SECONDS);
    }

    public function confirm(PhoneNumber $phone, string $code): void
    {
        if ($this->store->failedAttempts($phone) >= self::MAX_FAILED_ATTEMPTS) {
            throw new TooManyVerificationAttempts;
        }

        $expectedCode = $this->store->find($phone);

        if ($expectedCode === null || ! hash_equals($expectedCode, $code)) {
            $this->store->recordFailedAttempt($phone, self::CODE_TTL_SECONDS);

            throw new InvalidVerificationCode;
        }

        $this->store->forget($phone);
    }
}
