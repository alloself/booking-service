<?php

declare(strict_types=1);

namespace App\Domains\Identity\Application\Port;

use App\Domains\Identity\Domain\User\PhoneNumber;

interface VerificationCodeSender
{
    public function send(PhoneNumber $phone): string;
}
