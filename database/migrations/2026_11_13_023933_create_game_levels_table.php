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
        Schema::create('game_levels', function (Blueprint $table) {
            $table->id();
            $table->string('mode', 16);
            $table->unsignedTinyInteger('level_number');
            $table->unsignedInteger('time_limit_seconds')->default(180);
            $table->timestamps();

            $table->unique(['mode', 'level_number']);
        });

        $timestamp = now();
        $levels = [];

        foreach (['kuis', 'tts', 'memory'] as $mode) {
            foreach (range(1, 6) as $levelNumber) {
                $levels[] = [
                    'mode' => $mode,
                    'level_number' => $levelNumber,
                    'time_limit_seconds' => 180,
                    'created_at' => $timestamp,
                    'updated_at' => $timestamp,
                ];
            }
        }

        DB::table('game_levels')->insert($levels);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('game_levels');
    }
};
