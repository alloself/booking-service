<?php

declare(strict_types=1);

namespace App\Domains\Scheduling\Infrastructure\Persistence;

use App\Domains\Scheduling\Domain\Calendar\Calendar;
use App\Domains\Scheduling\Domain\Calendar\CalendarAlreadyExists;
use App\Domains\Scheduling\Domain\Calendar\CalendarId;
use App\Domains\Scheduling\Domain\Calendar\CalendarNotFound;
use App\Domains\Scheduling\Domain\Calendar\CalendarRepository;
use App\Domains\SharedKernel\Domain\Id\UserId;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Str;

final readonly class EloquentCalendarRepository implements CalendarRepository
{
    public function __construct(private CalendarMapper $mapper) {}

    public function nextIdentity(): CalendarId
    {
        return CalendarId::fromString((string) Str::uuid7());
    }

    public function findByOwner(UserId $ownerId): ?Calendar
    {
        $record = CalendarRecord::query()->firstWhere('user_id', $ownerId->toString());

        return $record === null ? null : $this->mapper->toCalendar($record->load('intervals'));
    }

    public function getByOwnerForUpdate(UserId $ownerId): Calendar
    {
        return $this->restored(
            CalendarRecord::query()->where('user_id', $ownerId->toString())->lockForUpdate()->first(),
        );
    }

    public function getByToken(string $token): Calendar
    {
        return $this->restored(CalendarRecord::query()->firstWhere('token', $token));
    }

    public function getByTokenForUpdate(string $token): Calendar
    {
        return $this->restored(CalendarRecord::query()->where('token', $token)->lockForUpdate()->first());
    }

    public function save(Calendar $calendar): void
    {
        try {
            $record = CalendarRecord::query()->updateOrCreate(
                ['id' => $calendar->id->toString()],
                $this->mapper->toAttributes($calendar),
            );
        } catch (UniqueConstraintViolationException) {
            throw new CalendarAlreadyExists;
        }

        $record->intervals()->delete();
        $record->intervals()->createMany($this->mapper->toIntervalAttributes($calendar));
    }

    private function restored(?CalendarRecord $record): Calendar
    {
        if ($record === null) {
            throw new CalendarNotFound;
        }

        return $this->mapper->toCalendar($record->load('intervals'));
    }
}
