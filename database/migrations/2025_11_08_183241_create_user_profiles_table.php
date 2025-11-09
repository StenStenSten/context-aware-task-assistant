<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('user_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');

            // 👇 Onboarding fields
            $table->string('workHours')->nullable();
            $table->string('productivityTime')->nullable();
            $table->string('notificationPreference')->nullable();
            $table->boolean('useLocation')->default(false);

            // JSON for habits, preferences, or future context data
            $table->json('habits')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('user_profiles');
    }
};
