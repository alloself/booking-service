<?php

declare(strict_types=1);

namespace App\Domains\Identity\Infrastructure\Http;

use Illuminate\Http\Request;

final class RequestPhone
{
    public static function digits(Request $request): string
    {
        $phone = $request->input('phone');

        return is_string($phone) ? (string) preg_replace('/\D+/', '', $phone) : '';
    }
}
