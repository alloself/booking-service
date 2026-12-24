<?php

declare(strict_types=1);

namespace App\Domains\Identity\Infrastructure\Http\Resources;

use App\Domains\Identity\Application\Contract\UserView;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @property UserView $resource */
final class MyProfileResource extends JsonResource
{
    /** @return array<string, string> */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->resource->id,
            'first_name' => $this->resource->firstName,
            'last_name' => $this->resource->lastName,
            'phone' => $this->resource->phone,
        ];
    }
}
