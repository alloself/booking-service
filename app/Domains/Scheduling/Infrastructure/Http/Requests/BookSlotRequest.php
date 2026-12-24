<?php

declare(strict_types=1);

namespace App\Domains\Scheduling\Infrastructure\Http\Requests;

use Carbon\CarbonImmutable;
use Illuminate\Foundation\Http\FormRequest;

final class BookSlotRequest extends FormRequest
{
    /** @return array<string, list<string>> */
    public function rules(): array
    {
        return ['starts_at' => ['required', 'string', 'date_format:Y-m-d\TH:i:sP']];
    }

    public function startsAt(): CarbonImmutable
    {
        return CarbonImmutable::parse($this->string('starts_at')->toString())->utc();
    }
}
