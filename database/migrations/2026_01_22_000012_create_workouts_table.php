<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('workouts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('workout_type_id')->constrained('workout_types');
            $table->string('name')->nullable(); // Custom name override
            $table->unsignedInteger('duration_minutes');
            $table->string('intensity')->default('moderate'); // light, moderate, intense
            $table->text('notes')->nullable();
            $table->unsignedInteger('calories_burned')->nullable();
            $table->timestamp('logged_at')->useCurrent();
            $table->unsignedInteger('xp_earned')->default(0);
            $table->timestamps();

            $table->index(['user_id', 'logged_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('workouts');
    }
};
