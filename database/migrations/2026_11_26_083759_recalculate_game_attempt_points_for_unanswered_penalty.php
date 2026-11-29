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
                'points' => DB::raw('(CAST(correct_count AS SIGNED) * 10) - (CAST(unanswered_count AS SIGNED) * 2)'),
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
                'points' => DB::raw('(CAST(correct_count AS SIGNED) * 10) - (CAST(wrong_count AS SIGNED) * 2)'),
            ]);
    }
};
