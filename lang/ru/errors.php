<?php

declare(strict_types=1);

return [
    'invalid_phone_number' => 'Проверьте номер телефона.',
    'phone_not_registered' => 'Этот номер ещё не зарегистрирован.',
    'phone_already_registered' => 'Этот номер только что зарегистрировали. Попробуйте войти.',
    'invalid_verification_code' => 'Неверный или устаревший код.',
    'too_many_verification_attempts' => 'Слишком много попыток. Попробуйте через несколько минут.',
    'calendar_not_found' => 'Календарь не найден.',
    'calendar_already_exists' => 'У вас уже есть календарь.',
    'invalid_group_capacity' => 'В группе может быть от 2 до 100 участников.',
    'schedule_without_working_days' => 'Выберите хотя бы один рабочий день.',
    'unknown_weekday' => 'Такого дня недели нет.',
    'time_outside_grid' => 'Время указывается с шагом 30 минут.',
    'interval_too_short' => 'Интервал должен длиться не меньше часа.',
    'overlapping_intervals' => 'Интервалы одного дня не должны пересекаться.',
    'bookings_outside_schedule' => 'Записей вне нового расписания: :conflicting_bookings.',
    'booking_not_found' => 'Запись не найдена.',
    'slot_not_offered' => 'Это время больше недоступно. Выберите другое.',
    'slot_full' => 'Свободных мест на это время уже нет. Выберите другое.',
    'already_booked' => 'Вы уже записаны на это время.',
    'booking_already_started' => 'Запись уже началась, отменить её нельзя.',
];
