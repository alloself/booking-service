<?php

declare(strict_types=1);

namespace App\Domains\Identity\Infrastructure\Http\Requests;

use App\Domains\Identity\Domain\User\PhoneNumber;
use Laravel\Fortify\Http\Requests\LoginRequest as FortifyLoginRequest;

final class LoginRequest extends FortifyLoginRequest
{
    /** @return array<string, list<string>> */
    public function rules(): array
    {
        return [
            'phone' => ['required', 'string', 'max:32'],
            'code' => ['required', 'string', 'digits:4'],
            'remember' => ['sometimes', 'boolean'],
        ];
    }

    public function phone(): PhoneNumber
    {
        return PhoneNumber::fromString($this->string('phone')->toString());
    }

    public function code(): string
    {
        return $this->string('code')->toString();
    }
}
