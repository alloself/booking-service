<?php

declare(strict_types=1);

namespace App\Domains\Scheduling\Domain\Slot;

final class SlotDuration
{
    public const int MINUTES = 60;

    public const int SECONDS = self::MINUTES * 60;
}
