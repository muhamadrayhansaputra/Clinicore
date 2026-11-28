<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::table('game_attempts')
            ->whereNotNull('completed_at')
            ->update([
                'points' => DB::raw('(correct_count * 10) - (unanswered_count * 2)'),
            ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('game_attempts')
            ->whereNotNull('completed_at')
            ->update([
                'points' => DB::raw('(correct_count * 10) - (wrong_count * 2)'),
            ]);
    }
};
