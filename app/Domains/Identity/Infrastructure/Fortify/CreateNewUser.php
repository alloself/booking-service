<?php

declare(strict_types=1);

namespace App\Domains\Identity\Infrastructure\Fortify;

use App\Domains\Identity\Application\SignIn\RegisterUserAction;
use App\Domains\Identity\Domain\User\PersonName;
use App\Domains\Identity\Domain\User\PhoneNumber;
use App\Domains\Identity\Infrastructure\Persistence\UserRecord;
use Illuminate\Support\Facades\Validator;
use Laravel\Fortify\Contracts\CreatesNewUsers;

final readonly class CreateNewUser implements CreatesNewUsers
{
    public function __construct(private RegisterUserAction $registerUser) {}

    /** @param array<string, mixed> $input */
    public function create(array $input): UserRecord
    {
        $validated = Validator::make($input, [
            'phone' => ['required', 'string', 'max:32'],
            'code' => ['required', 'string', 'digits:4'],
            'first_name' => ['required', 'string', 'max:80'],
            'last_name' => ['required', 'string', 'max:80'],
        ])->validate();

        $userId = $this->registerUser->handle(
            PhoneNumber::fromString($validated['phone']),
            $validated['code'],
            new PersonName($validated['first_name'], $validated['last_name']),
        );

        return UserRecord::query()->findOrFail($userId->toString());
    }
}
