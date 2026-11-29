<?php

namespace App\Filament\Resources\UserResource\RelationManagers;

use App\Models\GameAttempt;
use App\Models\GameLevel;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class GameAttemptsRelationManager extends RelationManager
{
    protected static string $relationship = 'gameAttempts';

    public function table(Table $table): Table
    {
        return $table
            ->heading('Riwayat permainan')
            ->description('Setiap baris adalah satu sesi permainan. Poin dan jawaban benar hanya dihitung setelah sesi selesai.')
            ->recordTitleAttribute('username')
            ->columns([
                TextColumn::make('gameLevel.mode')
                    ->label('Mode')
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'kuis' => 'Kuis',
                        'tts' => 'Teka-Teki Silang',
                        'memory' => 'Memory Card',
                        default => $state,
                    })
                    ->badge(),
                TextColumn::make('gameLevel.level_number')
                    ->label('Level')
                    ->sortable(),
                TextColumn::make('points')
                    ->label('Hasil poin')
                    ->state(fn (GameAttempt $record): string => $record->completed_at
                        ? $record->points.' PTS'
                        : 'Belum ada hasil')
                    ->sortable(),
                TextColumn::make('correct_count')
                    ->label('Jawaban benar')
                    ->state(fn (GameAttempt $record): string => $record->completed_at
                        ? $record->correct_count.' dari '.count($record->questions_snapshot ?? [])
                        : 'Belum dihitung'),
                TextColumn::make('completed_at')
                    ->label('Status sesi')
                    ->state(fn (GameAttempt $record): string => $record->completed_at ? 'Selesai' : 'Belum selesai')
                    ->badge()
                    ->color(fn (string $state): string => $state === 'Selesai' ? 'success' : 'warning'),
                TextColumn::make('started_at')
                    ->label('Dimulai')
                    ->dateTime('d M Y H:i')
                    ->sortable(),
                TextColumn::make('duration_seconds')
                    ->label('Durasi pengerjaan')
                    ->state(fn (GameAttempt $record): string => $record->duration_seconds !== null
                        ? $record->duration_seconds.' detik'
                        : 'Belum tersedia'),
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
                        fn (Builder $query, string $mode): Builder => $query->whereHas(
                            'gameLevel',
                            fn (Builder $query): Builder => $query->where('mode', $mode),
                        ),
                    )),
                SelectFilter::make('game_level_id')
                    ->label('Level')
                    ->options(fn (): array => GameLevel::query()
                        ->orderBy('mode')
                        ->orderBy('level_number')
                        ->get()
                        ->mapWithKeys(fn (GameLevel $gameLevel): array => [
                            $gameLevel->id => match ($gameLevel->mode) {
                                'kuis' => 'Kuis',
                                'tts' => 'Teka-Teki Silang',
                                'memory' => 'Memory Card',
                                default => $gameLevel->mode,
                            }.' - Level '.$gameLevel->level_number,
                        ])
                        ->all()),
                SelectFilter::make('completion_status')
                    ->label('Status sesi')
                    ->options([
                        'completed' => 'Selesai',
                        'incomplete' => 'Belum selesai',
                    ])
                    ->query(fn (Builder $query, array $data): Builder => match ($data['value'] ?? null) {
                        'completed' => $query->whereNotNull('completed_at'),
                        'incomplete' => $query->whereNull('completed_at'),
                        default => $query,
                    }),
            ])
            ->actions([])
            ->bulkActions([])
            ->defaultSort('started_at', 'desc');
    }
}
