<?php

declare(strict_types=1);

namespace App\Domains\Scheduling\Domain\Calendar;

use App\Domains\SharedKernel\Domain\Id\UserId;

interface CalendarRepository
{
    public function nextIdentity(): CalendarId;

    public function findByOwner(UserId $ownerId): ?Calendar;

    public function getByOwnerForUpdate(UserId $ownerId): Calendar;

    public function getByToken(string $token): Calendar;

    public function getByTokenForUpdate(string $token): Calendar;

    public function save(Calendar $calendar): void;
}
