<?php

declare(strict_types=1);

namespace App\Domains\Identity\Infrastructure\Persistence;

use App\Domains\Identity\Domain\User\PersonName;
use App\Domains\Identity\Domain\User\PhoneAlreadyRegistered;
use App\Domains\Identity\Domain\User\PhoneNumber;
use App\Domains\Identity\Domain\User\User;
use App\Domains\Identity\Domain\User\UserRepository;
use App\Domains\SharedKernel\Domain\Id\UserId;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Str;

final class EloquentUserRepository implements UserRepository
{
    public function nextIdentity(): UserId
    {
        return UserId::fromString((string) Str::uuid7());
    }

    public function find(UserId $id): ?User
    {
        return $this->toUser(UserRecord::query()->find($id->toString()));
    }

    public function findByPhone(PhoneNumber $phone): ?User
    {
        return $this->toUser(UserRecord::query()->firstWhere('phone', $phone->toString()));
    }

    public function save(User $user): void
    {
        try {
            UserRecord::query()->updateOrCreate(['id' => $user->id->toString()], [
                'phone' => $user->phone->toString(),
                'first_name' => $user->name->firstName,
                'last_name' => $user->name->lastName,
            ]);
        } catch (UniqueConstraintViolationException) {
            throw new PhoneAlreadyRegistered;
        }
    }

    private function toUser(?UserRecord $record): ?User
    {
        return $record === null ? null : new User(
            UserId::fromString($record->id),
            PhoneNumber::fromString($record->phone),
            new PersonName($record->first_name, $record->last_name),
        );
    }
}
