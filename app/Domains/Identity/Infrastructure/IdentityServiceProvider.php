<?php

declare(strict_types=1);

namespace App\Domains\Identity\Infrastructure;

use App\Domains\Identity\Application\Contract\UserDirectory;
use App\Domains\Identity\Application\Port\VerificationCodeSender;
use App\Domains\Identity\Application\Port\VerificationCodeStore;
use App\Domains\Identity\Domain\User\UserRepository;
use App\Domains\Identity\Infrastructure\Http\RequestPhone;
use App\Domains\Identity\Infrastructure\Persistence\EloquentUserDirectory;
use App\Domains\Identity\Infrastructure\Persistence\EloquentUserRepository;
use App\Domains\Identity\Infrastructure\Verification\CacheVerificationCodeStore;
use App\Domains\Identity\Infrastructure\Verification\TestCodeSender;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;

final class IdentityServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(UserRepository::class, EloquentUserRepository::class);
        $this->app->bind(UserDirectory::class, EloquentUserDirectory::class);
        $this->app->bind(VerificationCodeStore::class, CacheVerificationCodeStore::class);
        $this->app->bind(
            VerificationCodeSender::class,
            fn (): TestCodeSender => new TestCodeSender((string) config('booking.verification_code')),
        );
    }

    public function boot(): void
    {
        RateLimiter::for('verification-codes', fn (Request $request): array => [
            Limit::perMinute(10)->by('phone:'.RequestPhone::digits($request)),
            Limit::perMinute(60)->by('ip:'.$request->ip()),
        ]);
    }
}
