<?php

declare(strict_types=1);

namespace App\Domains\Identity\Domain\User;

final readonly class PersonName
{
    public function __construct(
        public string $firstName,
        public string $lastName,
    ) {}

    public function full(): string
    {
        return $this->firstName.' '.$this->lastName;
    }
}
