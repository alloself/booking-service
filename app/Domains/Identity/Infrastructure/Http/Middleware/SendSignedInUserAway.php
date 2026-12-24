<?php

declare(strict_types=1);

namespace App\Domains\Identity\Infrastructure\Http\Middleware;

use Closure;
use Illuminate\Auth\Middleware\RedirectIfAuthenticated;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

final class SendSignedInUserAway extends RedirectIfAuthenticated
{
    /** @param Closure(Request): Response $next */
    public function handle(Request $request, Closure $next, string ...$guards): Response
    {
        $isSignInOverApi = $request->wantsJson() && $request->routeIs('login.store', 'register.store');

        if ($isSignInOverApi && Auth::guard($guards[0] ?? null)->check()) {
            return response()->noContent();
        }

        return parent::handle($request, $next, ...$guards);
    }
}
