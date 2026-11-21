<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (Schema::hasTable('game_attempts')) {
            Schema::table('game_attempts', function (Blueprint $table) {
                $table->index(
                    ['game_level_id', 'completed_at', 'points', 'duration_seconds'],
                    'game_attempts_rank_idx',
                );
            });

            return;
        }

        Schema::create('game_attempts', function (Blueprint $table) {
            $table->id();
            $table->uuid('player_token')->index();
            $table->string('username', 32);
            $table->string('avatar', 32);
            $table->foreignId('game_level_id')->constrained()->restrictOnDelete();
            $table->unsignedInteger('time_limit_seconds');
            $table->json('questions_snapshot');
            $table->json('answers')->nullable();
            $table->json('results')->nullable();
            $table->timestamp('started_at');
            $table->timestamp('completed_at')->nullable();
            $table->unsignedInteger('duration_seconds')->nullable();
            $table->integer('points')->default(0);
            $table->unsignedTinyInteger('correct_count')->default(0);
            $table->unsignedTinyInteger('wrong_count')->default(0);
            $table->unsignedTinyInteger('unanswered_count')->default(0);
            $table->timestamps();

            $table->index(
                ['game_level_id', 'completed_at', 'points', 'duration_seconds'],
                'game_attempts_rank_idx',
            );
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('game_attempts');
    }
};
