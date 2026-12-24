<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bookings', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('calendar_id')->constrained()->cascadeOnDelete();
            $table->foreignUuid('user_id')->constrained()->cascadeOnDelete();
            $table->timestampTz('starts_at');
            $table->unsignedSmallInteger('seat');
            $table->timestampTz('canceled_at')->nullable();
            $table->timestampsTz();
            $table->index(['user_id', 'starts_at']);
        });

        DB::statement('create unique index bookings_active_seat on bookings (calendar_id, starts_at, seat) where canceled_at is null');
        DB::statement('create unique index bookings_active_client on bookings (calendar_id, starts_at, user_id) where canceled_at is null');

        Schema::create('webhook_deliveries', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('booking_id')->constrained()->cascadeOnDelete();
            $table->string('event', 64);
            $table->jsonb('payload');
            $table->string('status', 16)->index();
            $table->unsignedSmallInteger('attempts')->default(0);
            $table->text('last_error')->nullable();
            $table->timestampTz('delivered_at')->nullable();
            $table->timestampsTz();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('webhook_deliveries');
        Schema::dropIfExists('bookings');
    }
};
