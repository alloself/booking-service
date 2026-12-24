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
        Schema::create('calendars', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('user_id')->unique()->constrained()->cascadeOnDelete();
            $table->string('token', 32)->nullable()->unique();
            $table->string('business_name', 120)->nullable();
            $table->string('timezone', 64);
            $table->string('format', 16);
            $table->unsignedSmallInteger('capacity');
            $table->timestampsTz();
        });

        DB::statement(<<<'SQL'
            alter table calendars add constraint calendars_capacity_matches_format check (
                (format = 'individual' and capacity = 1)
                or (format = 'group' and capacity between 2 and 100)
            )
        SQL);

        Schema::create('schedule_intervals', function (Blueprint $table) {
            $table->id();
            $table->foreignUuid('calendar_id')->constrained()->cascadeOnDelete();
            $table->unsignedTinyInteger('weekday');
            $table->time('starts_at');
            $table->time('ends_at');
            $table->unique(['calendar_id', 'weekday', 'starts_at']);
        });

        DB::statement('alter table schedule_intervals add constraint schedule_intervals_weekday check (weekday between 1 and 7)');
        DB::statement("alter table schedule_intervals add constraint schedule_intervals_fits_slot check (ends_at - starts_at >= interval '60 minutes')");
    }

    public function down(): void
    {
        Schema::dropIfExists('schedule_intervals');
        Schema::dropIfExists('calendars');
    }
};
