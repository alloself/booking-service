<?php

declare(strict_types=1);

namespace App\Domains\Identity\Application\Contract;

use App\Domains\SharedKernel\Domain\Id\UserId;

interface UserDirectory
{
    public function get(UserId $id): UserView;

    /**
     * @param  list<UserId>  $ids
     * @return array<string, UserView>
     */
    public function getMany(array $ids): array;
}
