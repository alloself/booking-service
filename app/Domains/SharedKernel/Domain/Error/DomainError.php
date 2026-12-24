<?php

declare(strict_types=1);

namespace App\Domains\SharedKernel\Domain\Error;

use DomainException;

abstract class DomainError extends DomainException
{
    public function __construct(public readonly string $errorCode)
    {
        parent::__construct($errorCode);
    }

    /** @return array<string, int|string> */
    public function context(): array
    {
        return [];
    }
}
