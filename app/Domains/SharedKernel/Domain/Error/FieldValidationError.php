<?php

declare(strict_types=1);

namespace App\Domains\SharedKernel\Domain\Error;

abstract class FieldValidationError extends DomainError
{
    public function __construct(public readonly string $field, string $errorCode)
    {
        parent::__construct($errorCode);
    }
}
