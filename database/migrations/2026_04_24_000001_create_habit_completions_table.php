<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('habit_completions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('habit_id')->constrained()->onDelete('cascade');
            $table->dateTime('completed_at');
            $table->timestamps();

            $table->index(['habit_id', 'completed_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('habit_completions');
    }
};
