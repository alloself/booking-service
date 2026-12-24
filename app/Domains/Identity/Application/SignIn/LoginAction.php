<?php

declare(strict_types=1);

namespace App\Domains\Identity\Application\SignIn;

use App\Domains\Identity\Application\PhoneVerification\PhoneVerification;
use App\Domains\Identity\Domain\User\PhoneNotRegistered;
use App\Domains\Identity\Domain\User\PhoneNumber;
use App\Domains\Identity\Domain\User\UserRepository;
use App\Domains\SharedKernel\Domain\Id\UserId;

final readonly class LoginAction
{
    public function __construct(
        private PhoneVerification $phoneVerification,
        private UserRepository $users,
    ) {}

    public function handle(PhoneNumber $phone, string $code): UserId
    {
        $this->phoneVerification->confirm($phone, $code);

        return $this->users->findByPhone($phone)->id ?? throw new PhoneNotRegistered;
    }
}
