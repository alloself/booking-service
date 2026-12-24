<?php

declare(strict_types=1);

namespace App\Domains\Scheduling\Domain\Calendar;

use App\Domains\SharedKernel\Domain\Error\FieldValidationError;

final class InvalidGroupCapacity extends FieldValidationError
{
    public function __construct()
    {
        parent::__construct('capacity', 'invalid_group_capacity');
    }
}
