<?php

namespace App\Filament\Resources;

use App\Filament\Resources\GameAttemptResource\Pages;
use App\Models\GameAttempt;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables\Actions\BulkActionGroup;
use Filament\Tables\Actions\DeleteAction;
use Filament\Tables\Actions\DeleteBulkAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class GameAttemptResource extends Resource
{
    protected static ?string $model = GameAttempt::class;

    protected static ?string $navigationIcon = 'heroicon-o-trophy';

    protected static ?string $navigationLabel = 'Papan peringkat';

    protected static ?string $modelLabel = 'hasil permainan';

    protected static ?string $pluralModelLabel = 'hasil permainan';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([]);
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->with('gameLevel', 'user')
            ->whereNotNull('completed_at');
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('user.profile_picture_path')
                    ->label('Foto')
                    ->disk('public')
                    ->circular(),
                TextColumn::make('username')
                    ->label('Pemain')
                    ->formatStateUsing(fn (string $state, GameAttempt $record): string => $record->user?->username ?? $state)
                    ->searchable()
                    ->sortable(),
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
                    ->label('PTS')
                    ->sortable()
                    ->badge(),
                TextColumn::make('duration_seconds')
                    ->label('Waktu')
                    ->suffix(' detik')
                    ->sortable(),
                TextColumn::make('completed_at')
                    ->label('Selesai')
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
                        fn (Builder $query, string $mode): Builder => $query->whereHas(
                            'gameLevel',
                            fn (Builder $query): Builder => $query->where('mode', $mode),
                        ),
                    )),
            ])
            ->actions([
                DeleteAction::make()
                    ->label('Hapus hasil'),
            ])
            ->bulkActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()
                        ->label('Hapus hasil terpilih'),
                ]),
            ])
            ->defaultSort('completed_at', 'desc');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ManageGameAttempts::route('/'),
        ];
    }
}
