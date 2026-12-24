<?php

declare(strict_types=1);

namespace App\Domains\Scheduling\Infrastructure\Http\Controllers;

use App\Domains\Scheduling\Application\Query\PublicCalendarQuery;
use App\Domains\Scheduling\Infrastructure\Http\Resources\PublicCalendarResource;

final class PublicCalendarController
{
    public function show(string $token, PublicCalendarQuery $publicCalendar): PublicCalendarResource
    {
        return new PublicCalendarResource($publicCalendar->get($token));
    }
}
