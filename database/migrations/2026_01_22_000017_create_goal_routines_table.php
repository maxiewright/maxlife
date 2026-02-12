<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('goal_routines', function (Blueprint $table) {
            $table->id();
            $table->foreignId('goal_id')->constrained()->cascadeOnDelete();
            $table->foreignId('routine_id')->constrained()->cascadeOnDelete();
            $table->foreignId('milestone_id')->nullable()->constrained('goal_milestones')->nullOnDelete();
            $table->unsignedTinyInteger('contribution_weight')->default(5); // 1-10
            $table->timestamps();

            $table->unique(['goal_id', 'routine_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('goal_routines');
    }
};
