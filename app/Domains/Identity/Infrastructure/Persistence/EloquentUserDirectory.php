<?php

declare(strict_types=1);

namespace App\Domains\Identity\Infrastructure\Persistence;

use App\Domains\Identity\Application\Contract\UserDirectory;
use App\Domains\Identity\Application\Contract\UserView;
use App\Domains\SharedKernel\Domain\Id\UserId;

final class EloquentUserDirectory implements UserDirectory
{
    public function get(UserId $id): UserView
    {
        return $this->toView(UserRecord::query()->findOrFail($id->toString()));
    }

    public function getMany(array $ids): array
    {
        return UserRecord::query()
            ->whereKey(array_map(fn (UserId $id): string => $id->toString(), $ids))
            ->get()
            ->mapWithKeys(fn (UserRecord $record): array => [$record->id => $this->toView($record)])
            ->all();
    }

    private function toView(UserRecord $record): UserView
    {
        return new UserView(
            id: $record->id,
            firstName: $record->first_name,
            lastName: $record->last_name,
            fullName: $record->first_name.' '.$record->last_name,
            phone: $record->phone,
        );
    }
}
