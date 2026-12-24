<?php

declare(strict_types=1);

namespace App\Domains\Identity\Infrastructure\Fortify;

use App\Domains\Identity\Infrastructure\Http\RequestPhone;
use App\Domains\Identity\Infrastructure\Http\Requests\LoginRequest;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;
use Laravel\Fortify\Contracts\LoginResponse;
use Laravel\Fortify\Contracts\RegisterResponse;
use Laravel\Fortify\Fortify;
use Laravel\Fortify\Http\Requests\LoginRequest as FortifyLoginRequest;

final class FortifyServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(FortifyLoginRequest::class, LoginRequest::class);
        $this->app->singleton(LoginResponse::class, SignedInResponse::class);
        $this->app->singleton(RegisterResponse::class, SignedInResponse::class);
    }

    public function boot(): void
    {
        Fortify::createUsersUsing(CreateNewUser::class);
        Fortify::authenticateUsing(
            fn (LoginRequest $request): Authenticatable => $this->app->make(OtpSignIn::class)->userFor($request),
        );

        RateLimiter::for('login', fn (Request $request): Limit => Limit::perMinute(5)->by(
            'login|'.RequestPhone::digits($request).'|'.$request->ip(),
        ));
        RateLimiter::for('register', fn (Request $request): Limit => Limit::perMinute(60)->by('register|'.$request->ip()));

        $this->app->booted(function (): void {
            $routes = Route::getRoutes();
            $routes->refreshNameLookups();
            $routes->getByName('register.store')?->middleware('throttle:register');
        });
    }
}
