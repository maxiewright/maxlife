<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('user_favorite_quotes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('motivation_quote_id')->constrained()->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['user_id', 'motivation_quote_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('user_favorite_quotes');
    }
};
