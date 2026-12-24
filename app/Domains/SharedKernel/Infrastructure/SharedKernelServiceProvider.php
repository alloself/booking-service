<?php

declare(strict_types=1);

namespace App\Domains\SharedKernel\Infrastructure;

use App\Domains\SharedKernel\Application\Event\EventPublisher;
use App\Domains\SharedKernel\Application\Transaction\TransactionRunner;
use App\Domains\SharedKernel\Domain\Clock;
use App\Domains\SharedKernel\Infrastructure\Event\LaravelEventPublisher;
use App\Domains\SharedKernel\Infrastructure\Persistence\DatabaseTransactionRunner;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\ServiceProvider;

final class SharedKernelServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(Clock::class, SystemClock::class);
        $this->app->bind(EventPublisher::class, LaravelEventPublisher::class);
        $this->app->bind(TransactionRunner::class, DatabaseTransactionRunner::class);
    }

    public function boot(): void
    {
        JsonResource::withoutWrapping();
        Model::shouldBeStrict(! $this->app->isProduction());
    }
}
