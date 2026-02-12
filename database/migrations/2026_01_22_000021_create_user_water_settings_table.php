<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('user_water_settings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->unsignedInteger('daily_goal_ml')->default(2000);
            $table->unsignedInteger('glass_size_ml')->default(250);
            $table->boolean('reminder_enabled')->default(true);
            $table->unsignedInteger('reminder_interval_minutes')->default(60);
            $table->time('reminder_start_time')->default('08:00');
            $table->time('reminder_end_time')->default('20:00');
            $table->timestamps();

            $table->unique('user_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('user_water_settings');
    }
};
