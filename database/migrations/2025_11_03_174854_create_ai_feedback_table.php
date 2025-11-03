<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('ai_feedback', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('task_id')->constrained()->onDelete('cascade');
            $table->float('ai_rank')->default(0);
            $table->enum('user_action', ['accepted', 'ignored', 'snoozed', 'completed'])->default('ignored');
            $table->text('feedback_notes')->nullable();
            $table->timestamps();

            $table->index(['user_id', 'task_id', 'user_action']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ai_feedback');
    }
};
