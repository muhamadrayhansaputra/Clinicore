<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('game_levels', function (Blueprint $table) {
            $table->unsignedInteger('minimum_points_to_unlock')
                ->default(30)
                ->after('time_limit_seconds');
        });

        DB::table('game_levels')
            ->where('level_number', 1)
            ->update(['minimum_points_to_unlock' => 0]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('game_levels', function (Blueprint $table) {
            $table->dropColumn('minimum_points_to_unlock');
        });
    }
};
