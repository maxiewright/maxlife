<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('goal_habits', function (Blueprint $table) {
            $table->id();
            $table->foreignId('goal_id')->constrained()->cascadeOnDelete();
            $table->foreignId('habit_id')->constrained()->cascadeOnDelete();
            $table->foreignId('milestone_id')->nullable()->constrained('goal_milestones')->nullOnDelete();
            $table->unsignedTinyInteger('contribution_weight')->default(5); // 1-10
            $table->timestamps();

            $table->unique(['goal_id', 'habit_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('goal_habits');
    }
};
