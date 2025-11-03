<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('task_contexts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('task_id')->constrained()->onDelete('cascade');
            $table->string('context_type', 50);
            $table->string('context_value')->nullable();
            $table->timestamps();

            $table->index(['task_id', 'context_type']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('task_contexts');
    }
};
