<?php

declare(strict_types=1);

namespace App\Domains\Identity\Domain\User;

use App\Domains\SharedKernel\Domain\Error\ConflictError;

final class PhoneAlreadyRegistered extends ConflictError
{
    public function __construct()
    {
        parent::__construct('phone_already_registered');
    }
}
