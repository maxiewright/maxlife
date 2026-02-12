<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Add indexes for ai_chat_messages
        Schema::table('ai_chat_messages', function (Blueprint $table) {
            $table->index(['user_id', 'created_at']);
        });

        // Add indexes for friendships
        Schema::table('friendships', function (Blueprint $table) {
            $table->index(['friend_id', 'status']);
            $table->index('status');
        });

        // Add indexes for tasks (completed_at for date queries)
        Schema::table('tasks', function (Blueprint $table) {
            $table->index('completed_at');
        });

        // Add indexes for goal_milestones (completed_at)
        Schema::table('goal_milestones', function (Blueprint $table) {
            $table->index('completed_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('ai_chat_messages', function (Blueprint $table) {
            $table->dropIndex(['user_id', 'created_at']);
        });

        Schema::table('friendships', function (Blueprint $table) {
            $table->dropIndex(['friend_id', 'status']);
            $table->dropIndex(['status']);
        });

        Schema::table('tasks', function (Blueprint $table) {
            $table->dropIndex(['completed_at']);
        });

        Schema::table('goal_milestones', function (Blueprint $table) {
            $table->dropIndex(['completed_at']);
        });
    }
};
