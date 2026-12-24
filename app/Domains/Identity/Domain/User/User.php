<?php

declare(strict_types=1);

namespace App\Domains\Identity\Domain\User;

use App\Domains\SharedKernel\Domain\Id\UserId;

final class User
{
    public function __construct(
        public readonly UserId $id,
        public readonly PhoneNumber $phone,
        public private(set) PersonName $name,
    ) {}

    public function rename(PersonName $name): void
    {
        $this->name = $name;
    }
}
