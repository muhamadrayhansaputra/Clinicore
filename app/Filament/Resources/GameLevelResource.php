<?php

namespace App\Filament\Resources;

use App\Filament\Resources\GameLevelResource\Pages;
use App\Filament\Resources\GameLevelResource\RelationManagers;
use App\Models\GameLevel;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Grouping\Group;
use Filament\Tables\Table;

class GameLevelResource extends Resource
{
    protected static ?string $model = GameLevel::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $navigationLabel = 'Games';

    protected static ?string $modelLabel = 'level game';

    protected static ?string $pluralModelLabel = 'level game';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('mode')
                    ->label('Mode')
                    ->disabled()
                    ->dehydrated(),
                TextInput::make('level_number')
                    ->label('Level')
                    ->disabled()
                    ->dehydrated(),
                TextInput::make('time_limit_seconds')
                    ->label('Batas waktu (detik)')
                    ->numeric()
                    ->required()
                    ->minValue(15)
                    ->maxValue(3600),
                TextInput::make('minimum_points_to_unlock')
                    ->label('Minimum PTS untuk membuka level')
                    ->numeric()
                    ->rules(['integer'])
                    ->required()
                    ->minValue(0),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('mode')
                    ->label('Mode')
                    ->badge(),
                TextColumn::make('level_number')
                    ->label('Level')
                    ->sortable(),
                TextColumn::make('time_limit_seconds')
                    ->label('Batas waktu')
                    ->suffix(' detik')
                    ->sortable(),
                TextColumn::make('minimum_points_to_unlock')
                    ->label('Minimum PTS')
                    ->sortable(),
                TextColumn::make('questions_count')
                    ->counts('questions')
                    ->label('Jumlah soal')
                    ->badge()
                    ->suffix(' soal'),
            ])
            ->groups([
                Group::make('mode')
                    ->label('Mode')
                    ->getTitleFromRecordUsing(fn (GameLevel $record): string => match ($record->mode) {
                        'kuis' => 'Kuis',
                        'tts' => 'Teka-Teki Silang',
                        'memory' => 'Memory Card',
                        default => $record->mode,
                    }),
            ])
            ->defaultGroup('mode')
            ->defaultSort('level_number')
            ->actions([
                EditAction::make(),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            RelationManagers\QuestionsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListGameLevels::route('/'),
            'edit' => Pages\EditGameLevel::route('/{record}/edit'),
        ];
    }
}
