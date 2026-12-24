<?php

declare(strict_types=1);

namespace App\Domains\Identity\Application\Contract;

final readonly class UserView
{
    public function __construct(
        public string $id,
        public string $firstName,
        public string $lastName,
        public string $fullName,
        public string $phone,
    ) {}
}
