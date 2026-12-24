<?php

declare(strict_types=1);

namespace App\Domains\Scheduling\Infrastructure;

use App\Domains\Scheduling\Application\Port\CalendarTokenGenerator;
use App\Domains\Scheduling\Application\Query\ClientBookingsQuery;
use App\Domains\Scheduling\Domain\Booking\BookingRepository;
use App\Domains\Scheduling\Domain\Calendar\CalendarRepository;
use App\Domains\Scheduling\Domain\Slot\SlotPlanner;
use App\Domains\Scheduling\Infrastructure\Persistence\EloquentBookingRepository;
use App\Domains\Scheduling\Infrastructure\Persistence\EloquentCalendarRepository;
use App\Domains\Scheduling\Infrastructure\Persistence\Query\EloquentClientBookingsQuery;
use Illuminate\Support\ServiceProvider;

final class SchedulingServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(CalendarRepository::class, EloquentCalendarRepository::class);
        $this->app->bind(BookingRepository::class, EloquentBookingRepository::class);
        $this->app->bind(ClientBookingsQuery::class, EloquentClientBookingsQuery::class);
        $this->app->bind(CalendarTokenGenerator::class, RandomCalendarTokenGenerator::class);
        $this->app->bind(SlotPlanner::class, fn (): SlotPlanner => new SlotPlanner((int) config('booking.horizon_days')));
    }
}
