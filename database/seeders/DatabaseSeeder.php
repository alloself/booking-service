<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Domains\Identity\Domain\User\PersonName;
use App\Domains\Identity\Domain\User\PhoneNumber;
use App\Domains\Identity\Domain\User\User;
use App\Domains\Identity\Domain\User\UserRepository;
use App\Domains\Scheduling\Application\Booking\BookSlotAction;
use App\Domains\Scheduling\Application\Query\PublicCalendarQuery;
use App\Domains\Scheduling\Domain\Calendar\Attendance;
use App\Domains\Scheduling\Domain\Calendar\Calendar;
use App\Domains\Scheduling\Domain\Calendar\CalendarRepository;
use App\Domains\Scheduling\Domain\Calendar\WeeklySchedule;
use App\Domains\Scheduling\Domain\Calendar\WorkingInterval;
use App\Domains\SharedKernel\Domain\Id\UserId;
use Carbon\CarbonImmutable;
use Illuminate\Database\Seeder;

final class DatabaseSeeder extends Seeder
{
    public function __construct(
        private readonly UserRepository $users,
        private readonly CalendarRepository $calendars,
        private readonly PublicCalendarQuery $publicCalendar,
        private readonly BookSlotAction $bookSlot,
    ) {}

    public function run(): void
    {
        if ($this->users->findByPhone(PhoneNumber::fromString('+79000000001')) !== null) {
            return;
        }

        $this->publish('demo-barber', $this->user('+79000000001', 'Иван', 'Петров'), 'Барбершоп «Борода»', Attendance::individual(), [
            ...array_map(fn (int $weekday): WorkingInterval => WorkingInterval::of($weekday, '10:00', '13:00'), range(1, 5)),
            ...array_map(fn (int $weekday): WorkingInterval => WorkingInterval::of($weekday, '14:00', '19:00'), range(1, 5)),
            WorkingInterval::of(6, '11:00', '16:00'),
        ]);
        $this->publish('demo-yoga', $this->user('+79000000002', 'Мария', 'Соколова'), 'Йога на крыше', Attendance::group(3), [
            WorkingInterval::of(1, '18:00', '21:00'),
            WorkingInterval::of(3, '18:00', '21:00'),
            WorkingInterval::of(6, '10:00', '13:00'),
            WorkingInterval::of(7, '10:00', '13:00'),
        ]);

        $anna = $this->user('+79000000003', 'Анна', 'Смирнова');
        $oleg = $this->user('+79000000004', 'Олег', 'Кузнецов');

        $this->bookSlot->handle($anna, 'demo-barber', $this->startOf('demo-barber', slot: 1));
        $this->bookSlot->handle($anna, 'demo-yoga', $this->startOf('demo-yoga', slot: 0));
        $this->bookSlot->handle($oleg, 'demo-yoga', $this->startOf('demo-yoga', slot: 0));
    }

    private function user(string $phone, string $firstName, string $lastName): UserId
    {
        $user = new User($this->users->nextIdentity(), PhoneNumber::fromString($phone), new PersonName($firstName, $lastName));
        $this->users->save($user);

        return $user->id;
    }

    /** @param list<WorkingInterval> $intervals */
    private function publish(string $token, UserId $ownerId, string $businessName, Attendance $attendance, array $intervals): void
    {
        $calendar = Calendar::open($this->calendars->nextIdentity(), $ownerId, $businessName, 'Europe/Moscow');
        $calendar->changeSchedule($attendance, WeeklySchedule::of(...$intervals), $token);
        $this->calendars->save($calendar);
    }

    private function startOf(string $token, int $slot): CarbonImmutable
    {
        return array_merge(...array_values($this->publicCalendar->get($token)->slotsByDate))[$slot]->startsAt;
    }
}
