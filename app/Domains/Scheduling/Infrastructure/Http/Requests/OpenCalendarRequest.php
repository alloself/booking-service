<?php

declare(strict_types=1);

namespace App\Domains\Scheduling\Infrastructure\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

final class OpenCalendarRequest extends FormRequest
{
    /** @return array<string, list<string>> */
    public function rules(): array
    {
        return [
            'business_name' => ['nullable', 'string', 'max:120'],
            'timezone' => ['required', 'string', 'max:64', 'timezone:all_with_bc'],
        ];
    }

    public function businessName(): ?string
    {
        return $this->filled('business_name') ? $this->string('business_name')->toString() : null;
    }

    public function timeZone(): string
    {
        return $this->string('timezone')->toString();
    }
}
