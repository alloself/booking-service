<?php

declare(strict_types=1);

namespace App\Domains\SharedKernel\Infrastructure\Http;

use App\Domains\SharedKernel\Domain\Id\UserId;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Contracts\Auth\Factory;

final readonly class CurrentUser
{
    public function __construct(private Factory $auth) {}

    public function find(): ?UserId
    {
        $id = $this->auth->guard()->id();

        return is_string($id) ? UserId::fromString($id) : null;
    }

    public function id(): UserId
    {
        return $this->find() ?? throw new AuthenticationException;
    }
}
