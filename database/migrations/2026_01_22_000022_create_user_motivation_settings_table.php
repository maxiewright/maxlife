<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('user_motivation_settings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->boolean('daily_quote_enabled')->default(true);
            $table->time('daily_quote_time')->default('07:00');
            $table->boolean('random_motivation_enabled')->default(true);
            $table->unsignedInteger('random_motivation_frequency')->default(2); // times per day
            $table->json('preferred_categories')->nullable();
            $table->timestamps();

            $table->unique('user_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('user_motivation_settings');
    }
};
