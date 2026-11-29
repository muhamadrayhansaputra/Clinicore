<?php

namespace App\Filament\Widgets;

use App\Models\GameAttempt;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;
use Illuminate\Database\Eloquent\Builder;

class PlayerModeProgress extends BaseWidget
{
    public function table(Table $table): Table
    {
        $progressQuery = GameAttempt::query()
            ->join('users', 'users.id', '=', 'game_attempts.user_id')
            ->join('game_levels', 'game_levels.id', '=', 'game_attempts.game_level_id')
            ->whereNotNull('game_attempts.completed_at')
            ->selectRaw(
                'MIN(game_attempts.id) as id, users.name as player_name, users.username as player_username, game_levels.mode as mode, MAX(game_levels.level_number) as highest_level, COUNT(game_attempts.id) as completed_attempts, MAX(game_attempts.completed_at) as last_completed_at',
            )
            ->groupBy('users.id', 'users.name', 'users.username', 'game_levels.mode');

        return $table
            ->heading('Progress pemain per mode')
            ->query(GameAttempt::query()->fromSub($progressQuery, 'game_attempts'))
            ->columns([
                TextColumn::make('player_name')
                    ->label('Pemain')
                    ->description(fn (GameAttempt $record): string => '@'.$record->player_username)
                    ->searchable(query: fn (Builder $query, string $search): Builder => $query
                        ->where(function (Builder $query) use ($search): void {
                            $query->where('player_name', 'like', "%{$search}%")
                                ->orWhere('player_username', 'like', "%{$search}%");
                        })),
                TextColumn::make('mode')
                    ->label('Mode')
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'kuis' => 'Kuis',
                        'tts' => 'Teka-Teki Silang',
                        'memory' => 'Memory Card',
                        default => $state,
                    })
                    ->badge()
                    ->sortable(),
                TextColumn::make('highest_level')
                    ->label('Level tertinggi selesai')
                    ->formatStateUsing(fn (int|string $state): string => "Level {$state}")
                    ->badge()
                    ->color('success')
                    ->sortable(),
                TextColumn::make('completed_attempts')
                    ->label('Sesi selesai')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('last_completed_at')
                    ->label('Terakhir selesai')
                    ->dateTime('d M Y H:i')
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('mode')
                    ->label('Mode')
                    ->options([
                        'kuis' => 'Kuis',
                        'tts' => 'Teka-Teki Silang',
                        'memory' => 'Memory Card',
                    ])
                    ->query(fn (Builder $query, array $data): Builder => $query->when(
                        $data['value'] ?? null,
                        fn (Builder $query, string $mode): Builder => $query->where('mode', $mode),
                    )),
            ])
            ->defaultSort('last_completed_at', 'desc')
            ->paginated([10, 25, 50]);
    }
}
