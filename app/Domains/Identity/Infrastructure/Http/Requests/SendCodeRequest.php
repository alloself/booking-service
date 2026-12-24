<?php

declare(strict_types=1);

namespace App\Domains\Identity\Infrastructure\Http\Requests;

use App\Domains\Identity\Domain\User\PhoneNumber;
use Illuminate\Foundation\Http\FormRequest;

final class SendCodeRequest extends FormRequest
{
    /** @return array<string, list<string>> */
    public function rules(): array
    {
        return ['phone' => ['required', 'string', 'max:32']];
    }

    public function phone(): PhoneNumber
    {
        return PhoneNumber::fromString($this->string('phone')->toString());
    }
}
