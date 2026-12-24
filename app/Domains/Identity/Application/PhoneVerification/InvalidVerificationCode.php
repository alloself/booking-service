<?php

declare(strict_types=1);

namespace App\Domains\Identity\Application\PhoneVerification;

use App\Domains\SharedKernel\Domain\Error\FieldValidationError;

final class InvalidVerificationCode extends FieldValidationError
{
    public function __construct()
    {
        parent::__construct('code', 'invalid_verification_code');
    }
}
