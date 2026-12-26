<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bookings', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('calendar_id')->constrained()->cascadeOnDelete();
            $table->foreignUuid('user_id')->constrained()->cascadeOnDelete();
            $table->dateTimeTz('starts_at');
            $table->unsignedSmallInteger('seat');
            $table->dateTimeTz('canceled_at')->nullable();
            $table->boolean('is_active')->nullable()->storedAs('case when canceled_at is null then true end');
            $table->timestampsTz();
            $table->index(['user_id', 'starts_at']);
            $table->unique(['calendar_id', 'starts_at', 'seat', 'is_active'], 'bookings_active_seat');
            $table->unique(['calendar_id', 'starts_at', 'user_id', 'is_active'], 'bookings_active_client');
        });

        Schema::create('webhook_deliveries', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('booking_id')->constrained()->cascadeOnDelete();
            $table->string('event', 64);
            $table->jsonb('payload');
            $table->string('status', 16)->index();
            $table->unsignedSmallInteger('attempts')->default(0);
            $table->text('last_error')->nullable();
            $table->dateTimeTz('delivered_at')->nullable();
            $table->timestampsTz();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('webhook_deliveries');
        Schema::dropIfExists('bookings');
    }
};
