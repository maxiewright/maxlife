<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('routines', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('icon')->nullable();
            $table->string('time_of_day')->default('morning'); // morning, afternoon, evening, anytime
            $table->json('days_of_week')->nullable(); // [1,2,3,4,5]
            $table->time('reminder_time')->nullable();
            $table->unsignedInteger('xp_value')->default(10);
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->softDeletes();

            $table->index(['user_id', 'is_active', 'time_of_day']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('routines');
    }
};
