<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('goal_milestones', function (Blueprint $table) {
            $table->id();
            $table->foreignId('goal_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->text('description')->nullable();
            $table->date('date_start');
            $table->date('date_end');
            $table->string('status')->default('pending'); // pending, in_progress, completed, skipped
            $table->string('difficulty')->default('medium'); // easy, medium, hard, very_hard, boss_level
            $table->string('difficulty_label')->nullable();
            $table->unsignedInteger('xp_reward')->default(100);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamp('completed_at')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index(['goal_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('goal_milestones');
    }
};
