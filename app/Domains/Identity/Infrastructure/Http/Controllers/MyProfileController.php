<?php

declare(strict_types=1);

namespace App\Domains\Identity\Infrastructure\Http\Controllers;

use App\Domains\Identity\Application\Contract\UserDirectory;
use App\Domains\Identity\Infrastructure\Http\Resources\MyProfileResource;
use App\Domains\SharedKernel\Infrastructure\Http\CurrentUser;

final class MyProfileController
{
    public function show(CurrentUser $currentUser, UserDirectory $users): MyProfileResource
    {
        return new MyProfileResource($users->get($currentUser->id()));
    }
}
