<?php

declare(strict_types=1);

namespace App\Domains\Identity\Domain\User;

use App\Domains\SharedKernel\Domain\Id\UserId;

interface UserRepository
{
    public function nextIdentity(): UserId;

    public function find(UserId $id): ?User;

    public function findByPhone(PhoneNumber $phone): ?User;

    public function save(User $user): void;
}
