<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::dropIfExists('ai_feedback');
    }

    public function down(): void
    {
        // The unused feedback table is not restored.
    }
};
