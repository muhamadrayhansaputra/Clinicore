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
        if (! Schema::hasColumn('game_attempts', 'user_id')) {
            Schema::table('game_attempts', function (Blueprint $table) {
                $table->foreignId('user_id')->nullable()->after('id');
            });
        }

        if (! Schema::hasIndex('game_attempts', 'game_attempts_user_progress_idx')) {
            Schema::table('game_attempts', function (Blueprint $table) {
                $table->index(['user_id', 'completed_at'], 'game_attempts_user_progress_idx');
            });
        }

        if (! Schema::hasForeignKey('game_attempts', 'game_attempts_user_id_foreign')) {
            Schema::table('game_attempts', function (Blueprint $table) {
                $table->foreign('user_id')->references('id')->on('users')->cascadeOnDelete();
            });
        }

        $playerTokenIndexes = collect(Schema::getIndexes('game_attempts'))
            ->filter(fn (array $index): bool => in_array('player_token', $index['columns'], true));

        foreach ($playerTokenIndexes as $index) {
            Schema::table('game_attempts', function (Blueprint $table) use ($index): void {
                $table->dropIndex($index['name']);
            });
        }

        if (Schema::hasColumn('game_attempts', 'player_token')) {
            Schema::table('game_attempts', function (Blueprint $table) {
                $table->dropColumn('player_token');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('game_attempts', function (Blueprint $table) {
            $table->dropIndex('game_attempts_user_progress_idx');
            $table->dropConstrainedForeignId('user_id');
            $table->uuid('player_token')->nullable()->index();
        });
    }
};
