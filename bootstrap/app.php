<?php

declare(strict_types=1);

use App\Domains\Identity\Infrastructure\Http\Middleware\SendSignedInUserAway;
use App\Domains\SharedKernel\Domain\Error\DomainError;
use App\Domains\SharedKernel\Infrastructure\Http\DomainErrorRenderer;
use App\Domains\SharedKernel\Infrastructure\Http\SetLocale;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        apiPrefix: 'api/v1',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->trustProxies(at: '*', headers: Request::HEADER_X_FORWARDED_PROTO);
        $middleware->redirectGuestsTo('/login');
        $middleware->statefulApi();
        $middleware->alias(['guest' => SendSignedInUserAway::class]);
        $middleware->web(prepend: [SetLocale::class]);
        $middleware->api(prepend: [SetLocale::class]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request): bool => $request->is('api/*') || $request->expectsJson(),
        );
        $exceptions->dontReport(DomainError::class);
        $exceptions->render(fn (DomainError $error) => app(DomainErrorRenderer::class)->render($error));
    })->create();
