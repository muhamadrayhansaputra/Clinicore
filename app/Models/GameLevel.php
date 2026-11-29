<?php

namespace App\Models;

use Database\Factories\GameLevelFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class GameLevel extends Model
{
    /** @use HasFactory<GameLevelFactory> */
    use HasFactory;

    protected $fillable = [
        'mode',
        'level_number',
        'time_limit_seconds',
        'minimum_points_to_unlock',
    ];

    protected function casts(): array
    {
        return [
            'minimum_points_to_unlock' => 'integer',
        ];
    }

    public function questions(): HasMany
    {
        return $this->hasMany(GameQuestion::class)->orderBy('position');
    }

    public function attempts(): HasMany
    {
        return $this->hasMany(GameAttempt::class);
    }
}
