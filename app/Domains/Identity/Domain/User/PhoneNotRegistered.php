<?php

declare(strict_types=1);

namespace App\Domains\Identity\Domain\User;

use App\Domains\SharedKernel\Domain\Error\FieldValidationError;

final class PhoneNotRegistered extends FieldValidationError
{
    public function __construct()
    {
        parent::__construct('phone', 'phone_not_registered');
    }
}
