<?php

namespace App\Models;

use Database\Factories\GameAttemptFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GameAttempt extends Model
{
    /** @use HasFactory<GameAttemptFactory> */
    use HasFactory;

    protected $fillable = [
        'user_id',
        'username',
        'avatar',
        'game_level_id',
        'time_limit_seconds',
        'questions_snapshot',
        'answers',
        'results',
        'started_at',
        'completed_at',
        'duration_seconds',
        'points',
        'correct_count',
        'wrong_count',
        'unanswered_count',
    ];

    protected function casts(): array
    {
        return [
            'questions_snapshot' => 'array',
            'answers' => 'array',
            'results' => 'array',
            'started_at' => 'datetime',
            'completed_at' => 'datetime',
        ];
    }

    public function gameLevel(): BelongsTo
    {
        return $this->belongsTo(GameLevel::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
