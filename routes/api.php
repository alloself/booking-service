<?php

declare(strict_types=1);

use App\Domains\Identity\Infrastructure\Http\Controllers\MyProfileController;
use App\Domains\Identity\Infrastructure\Http\Controllers\VerificationCodeController;
use App\Domains\Scheduling\Infrastructure\Http\Controllers\BookingController;
use App\Domains\Scheduling\Infrastructure\Http\Controllers\OwnCalendarController;
use App\Domains\Scheduling\Infrastructure\Http\Controllers\PublicCalendarController;
use Illuminate\Support\Facades\Route;

Route::post('verification-codes', [VerificationCodeController::class, 'store'])->middleware('throttle:verification-codes');

Route::get('calendars/{token}', [PublicCalendarController::class, 'show']);

Route::middleware('auth:sanctum')->group(function (): void {
    Route::get('me', [MyProfileController::class, 'show']);

    Route::get('calendar', [OwnCalendarController::class, 'show']);
    Route::post('calendar', [OwnCalendarController::class, 'open']);
    Route::put('calendar/schedule', [OwnCalendarController::class, 'changeSchedule']);

    Route::post('calendars/{token}/bookings', [BookingController::class, 'store']);
    Route::get('bookings', [BookingController::class, 'index']);
    Route::post('bookings/{bookingId}/cancel', [BookingController::class, 'cancel'])->whereUuid('bookingId');
});
