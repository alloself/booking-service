<?php

declare(strict_types=1);

namespace App\Domains\Identity\Domain\User;

use App\Domains\SharedKernel\Domain\Error\FieldValidationError;

final class InvalidPhoneNumber extends FieldValidationError
{
    public function __construct()
    {
        parent::__construct('phone', 'invalid_phone_number');
    }
}
