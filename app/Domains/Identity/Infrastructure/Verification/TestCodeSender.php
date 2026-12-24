<?php

declare(strict_types=1);

namespace App\Domains\Identity\Infrastructure\Verification;

use App\Domains\Identity\Application\Port\VerificationCodeSender;
use App\Domains\Identity\Domain\User\PhoneNumber;

final readonly class TestCodeSender implements VerificationCodeSender
{
    public function __construct(private string $code) {}

    public function send(PhoneNumber $phone): string
    {
        return $this->code;
    }
}
