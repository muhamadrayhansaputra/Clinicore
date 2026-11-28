<?php

namespace App\Filament\Resources\UserResource\RelationManagers;

use App\Models\GameAttempt;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class GameAttemptsRelationManager extends RelationManager
{
    protected static string $relationship = 'gameAttempts';

    public function table(Table $table): Table
    {
        return $table
            ->heading('Progress permainan per mode dan level')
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
                    ->label('Poin')
                    ->suffix(' PTS')
                    ->sortable(),
                TextColumn::make('correct_count')
                    ->label('Benar'),
                TextColumn::make('completed_at')
                    ->label('Status')
                    ->state(fn (GameAttempt $record): string => $record->completed_at ? 'Selesai' : 'Belum selesai')
                    ->badge()
                    ->color(fn (string $state): string => $state === 'Selesai' ? 'success' : 'warning'),
                TextColumn::make('started_at')
                    ->label('Dimulai')
                    ->dateTime('d M Y H:i')
                    ->sortable(),
            ])
            ->filters([])
            ->actions([])
            ->bulkActions([])
            ->defaultSort('started_at', 'desc');
    }
}
