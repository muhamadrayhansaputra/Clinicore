<?php

namespace App\Models;

use Database\Factories\GameQuestionFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GameQuestion extends Model
{
    /** @use HasFactory<GameQuestionFactory> */
    use HasFactory;

    protected $fillable = [
        'game_level_id',
        'position',
        'prompt',
        'option_a',
        'option_b',
        'option_c',
        'option_d',
        'answer',
        'crossword_direction',
        'crossword_row',
        'crossword_column',
    ];

    protected function casts(): array
    {
        return [
            'crossword_row' => 'integer',
            'crossword_column' => 'integer',
        ];
    }

    public function gameLevel(): BelongsTo
    {
        return $this->belongsTo(GameLevel::class);
    }
}
