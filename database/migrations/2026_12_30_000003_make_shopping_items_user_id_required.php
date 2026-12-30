<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('shopping_items')->whereNull('user_id')->delete();
        DB::statement('ALTER TABLE shopping_items ALTER COLUMN user_id SET NOT NULL');
    }

    public function down(): void
    {
        DB::statement('ALTER TABLE shopping_items ALTER COLUMN user_id DROP NOT NULL');
    }
};
