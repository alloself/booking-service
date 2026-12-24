<?php

declare(strict_types=1);

return [
    'invalid_phone_number' => 'Check the phone number.',
    'phone_not_registered' => 'This phone number is not registered yet.',
    'phone_already_registered' => 'This phone number has just been registered. Try signing in.',
    'invalid_verification_code' => 'The code is wrong or has expired.',
    'too_many_verification_attempts' => 'Too many attempts. Try again in a few minutes.',
    'calendar_not_found' => 'Calendar not found.',
    'calendar_already_exists' => 'You already have a calendar.',
    'invalid_group_capacity' => 'A group can have from 2 to 100 participants.',
    'schedule_without_working_days' => 'Choose at least one working day.',
    'unknown_weekday' => 'There is no such weekday.',
    'time_outside_grid' => 'Time is set in 30-minute steps.',
    'interval_too_short' => 'An interval must last at least an hour.',
    'overlapping_intervals' => 'Intervals of one day must not overlap.',
    'bookings_outside_schedule' => 'Bookings outside the new schedule: :conflicting_bookings.',
    'booking_not_found' => 'Booking not found.',
    'slot_not_offered' => 'This time is no longer available. Choose another one.',
    'slot_full' => 'No places are left at this time. Choose another one.',
    'already_booked' => 'You have already booked this time.',
    'booking_already_started' => 'The booking has already started and cannot be canceled.',
];
