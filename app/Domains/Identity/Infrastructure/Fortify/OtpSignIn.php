<?php

declare(strict_types=1);

namespace App\Domains\Identity\Infrastructure\Fortify;

use App\Domains\Identity\Application\SignIn\LoginAction;
use App\Domains\Identity\Infrastructure\Http\Requests\LoginRequest;
use App\Domains\Identity\Infrastructure\Persistence\UserRecord;

final readonly class OtpSignIn
{
    public function __construct(private LoginAction $login) {}

    public function userFor(LoginRequest $request): UserRecord
    {
        $userId = $this->login->handle($request->phone(), $request->code());

        return UserRecord::query()->findOrFail($userId->toString());
    }
}
