<?php

declare(strict_types=1);

use App\Domains\Identity\Domain\User\User;
use App\Domains\Scheduling\Application\Booking\BookSlotAction;
use App\Domains\Scheduling\Application\Query\PublicCalendarQuery;
use App\Domains\Scheduling\Domain\Booking\BookingConflict;
use App\Domains\Scheduling\Domain\Calendar\Calendar;
use Illuminate\Support\Facades\DB;

function attemptInParallel(Calendar $calendar, int $clientsCount): array
{
    $clients = array_map(fn (): User => registeredUser(), range(1, $clientsCount));
    $slotsByDate = app(PublicCalendarQuery::class)->get($calendar->token)->slotsByDate;
    $startsAt = array_first(array_first($slotsByDate))->startsAt;
    $resultsFile = tempnam(sys_get_temp_dir(), 'bookings');
    $releaseAt = microtime(true) + 1;
    $processIds = [];

    DB::disconnect();

    foreach ($clients as $client) {
        $processId = pcntl_fork();

        if ($processId === 0) {
            try {
                DB::reconnect();
                time_sleep_until($releaseAt);
                app(BookSlotAction::class)->handle($client->id, $calendar->token, $startsAt);
                $result = 'booked';
            } catch (BookingConflict $conflict) {
                $result = $conflict->errorCode;
            } catch (Throwable $exception) {
                $result = 'error: '.str_replace(PHP_EOL, ' ', $exception->getMessage());
            }

            file_put_contents($resultsFile, $result.PHP_EOL, FILE_APPEND | LOCK_EX);
            posix_kill(posix_getpid(), SIGKILL);
        }

        $processIds[] = $processId;
    }

    foreach ($processIds as $processId) {
        pcntl_waitpid($processId, $status);
    }

    DB::reconnect();
    $results = array_count_values(file($resultsFile, FILE_IGNORE_NEW_LINES));
    unlink($resultsFile);
    ksort($results);

    return $results;
}

afterEach(function (): void {
    DB::statement('truncate users, jobs restart identity cascade');
});

it('не превышает лимит, когда клиенты записываются одновременно', function (int $capacity): void {
    $everyDay = array_map(fn (int $weekday): array => [$weekday, '00:00', '23:00'], range(1, 7));
    $calendar = publishedCalendar(capacity: $capacity, intervals: $everyDay);

    $results = attemptInParallel($calendar, clientsCount: 12);

    expect($results)->toBe(['booked' => $capacity, 'slot_full' => 12 - $capacity])
        ->and(activeBookings($calendar))->toHaveCount($capacity);
})->with(['индивидуально' => 1, 'группа' => 5]);
