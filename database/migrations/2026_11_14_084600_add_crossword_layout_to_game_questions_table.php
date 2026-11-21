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
        Schema::table('game_questions', function (Blueprint $table) {
            $table->string('crossword_direction', 8)->nullable();
            $table->unsignedTinyInteger('crossword_row')->nullable();
            $table->unsignedTinyInteger('crossword_column')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('game_questions', function (Blueprint $table) {
            $table->dropColumn(['crossword_direction', 'crossword_row', 'crossword_column']);
        });
    }
};
