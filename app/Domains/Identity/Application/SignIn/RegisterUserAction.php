<?php

declare(strict_types=1);

namespace App\Domains\Identity\Application\SignIn;

use App\Domains\Identity\Application\PhoneVerification\PhoneVerification;
use App\Domains\Identity\Domain\User\PersonName;
use App\Domains\Identity\Domain\User\PhoneNumber;
use App\Domains\Identity\Domain\User\User;
use App\Domains\Identity\Domain\User\UserRepository;
use App\Domains\SharedKernel\Domain\Id\UserId;

final readonly class RegisterUserAction
{
    public function __construct(
        private PhoneVerification $phoneVerification,
        private UserRepository $users,
    ) {}

    public function handle(PhoneNumber $phone, string $code, PersonName $name): UserId
    {
        $this->phoneVerification->confirm($phone, $code);

        $user = $this->users->findByPhone($phone) ?? new User($this->users->nextIdentity(), $phone, $name);
        $user->rename($name);
        $this->users->save($user);

        return $user->id;
    }
}
