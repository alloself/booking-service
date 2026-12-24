<?php

declare(strict_types=1);

namespace App\Domains\SharedKernel\Infrastructure\Http;

use Closure;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

final readonly class SetLocale
{
    private const array SUPPORTED_LOCALES = ['ru', 'en'];

    public function __construct(private Application $app) {}

    public function handle(Request $request, Closure $next): Response
    {
        $this->app->setLocale($request->getPreferredLanguage(self::SUPPORTED_LOCALES) ?? self::SUPPORTED_LOCALES[0]);

        return $next($request);
    }
}
