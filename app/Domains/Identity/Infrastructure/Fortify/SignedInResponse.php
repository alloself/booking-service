<?php

declare(strict_types=1);

namespace App\Domains\Identity\Infrastructure\Fortify;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Laravel\Fortify\Contracts\LoginResponse;
use Laravel\Fortify\Contracts\RegisterResponse;
use Laravel\Fortify\Fortify;
use Symfony\Component\HttpFoundation\Response;

final class SignedInResponse implements LoginResponse, RegisterResponse
{
    public function toResponse($request): Response
    {
        return $request->wantsJson()
            ? new JsonResponse('', 204)
            : new RedirectResponse(Fortify::redirects('login'));
    }
}
