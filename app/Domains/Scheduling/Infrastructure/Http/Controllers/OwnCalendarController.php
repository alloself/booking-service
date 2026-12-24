<?php

declare(strict_types=1);

namespace App\Domains\Scheduling\Infrastructure\Http\Controllers;

use App\Domains\Scheduling\Application\Calendar\ChangeScheduleAction;
use App\Domains\Scheduling\Application\Calendar\OpenCalendarAction;
use App\Domains\Scheduling\Application\Query\OwnCalendarQuery;
use App\Domains\Scheduling\Infrastructure\Http\Requests\ChangeScheduleRequest;
use App\Domains\Scheduling\Infrastructure\Http\Requests\OpenCalendarRequest;
use App\Domains\Scheduling\Infrastructure\Http\Resources\OwnCalendarResource;
use App\Domains\SharedKernel\Infrastructure\Http\CurrentUser;

final readonly class OwnCalendarController
{
    public function __construct(
        private CurrentUser $currentUser,
        private OwnCalendarQuery $ownCalendar,
    ) {}

    public function show(): OwnCalendarResource
    {
        return new OwnCalendarResource($this->ownCalendar->find($this->currentUser->id()));
    }

    public function open(OpenCalendarRequest $request, OpenCalendarAction $openCalendar): OwnCalendarResource
    {
        $openCalendar->handle($this->currentUser->id(), $request->businessName(), $request->timeZone());

        return $this->show();
    }

    public function changeSchedule(ChangeScheduleRequest $request, ChangeScheduleAction $changeSchedule): OwnCalendarResource
    {
        $changeSchedule->handle($request->command($this->currentUser->id()));

        return $this->show();
    }
}
