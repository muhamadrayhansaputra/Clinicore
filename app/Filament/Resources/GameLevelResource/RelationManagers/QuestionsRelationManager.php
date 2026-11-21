<?php

namespace App\Filament\Resources\GameLevelResource\RelationManagers;

use App\Models\GameQuestion;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Actions\CreateAction;
use Filament\Tables\Actions\DeleteAction;
use Filament\Tables\Actions\DeleteBulkAction;
use Filament\Tables\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Validation\Rules\Unique;

class QuestionsRelationManager extends RelationManager
{
    protected static string $relationship = 'questions';

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('position')
                    ->label('Nomor soal')
                    ->numeric()
                    ->integer()
                    ->required()
                    ->minValue(1)
                    ->maxValue(255)
                    ->default(fn (): int => ((int) $this->getOwnerRecord()->questions()->max('position')) + 1)
                    ->unique(
                        table: GameQuestion::class,
                        column: 'position',
                        ignoreRecord: true,
                        modifyRuleUsing: fn (Unique $rule): Unique => $rule
                            ->where('game_level_id', $this->getOwnerRecord()->getKey()),
                    ),
                Textarea::make('prompt')
                    ->label(match ($this->getOwnerRecord()->mode) {
                        'tts' => 'Petunjuk teka-teki',
                        'memory' => 'Sisi pertama kartu',
                        default => 'Pertanyaan',
                    })
                    ->required()
                    ->rows(3)
                    ->maxLength(1000)
                    ->columnSpanFull(),
                TextInput::make('option_a')
                    ->label('Pilihan A')
                    ->required()
                    ->maxLength(255)
                    ->live()
                    ->visible(fn (): bool => $this->getOwnerRecord()->mode === 'kuis'),
                TextInput::make('option_b')
                    ->label('Pilihan B')
                    ->required()
                    ->maxLength(255)
                    ->live()
                    ->visible(fn (): bool => $this->getOwnerRecord()->mode === 'kuis'),
                TextInput::make('option_c')
                    ->label('Pilihan C')
                    ->required()
                    ->maxLength(255)
                    ->live()
                    ->visible(fn (): bool => $this->getOwnerRecord()->mode === 'kuis'),
                TextInput::make('option_d')
                    ->label('Pilihan D')
                    ->required()
                    ->maxLength(255)
                    ->live()
                    ->visible(fn (): bool => $this->getOwnerRecord()->mode === 'kuis'),
                Select::make('answer')
                    ->label('Jawaban benar')
                    ->options(fn (Get $get): array => array_filter([
                        'a' => $get('option_a'),
                        'b' => $get('option_b'),
                        'c' => $get('option_c'),
                        'd' => $get('option_d'),
                    ]))
                    ->required()
                    ->native(false)
                    ->visible(fn (): bool => $this->getOwnerRecord()->mode === 'kuis'),
                TextInput::make('answer')
                    ->label($this->getOwnerRecord()->mode === 'tts' ? 'Jawaban istilah' : 'Pasangan kartu')
                    ->required()
                    ->maxLength($this->getOwnerRecord()->mode === 'tts' ? 40 : 255)
                    ->rules($this->getOwnerRecord()->mode === 'tts' ? ['regex:/[\p{L}\p{N}]/u'] : [])
                    ->validationMessages([
                        'regex' => 'Jawaban TTS harus berisi minimal satu huruf atau angka.',
                    ])
                    ->visible(fn (): bool => $this->getOwnerRecord()->mode !== 'kuis'),
                Section::make('Posisi di papan TTS')
                    ->description('Nomor petunjuk mengikuti nomor soal. Atur titik awal setiap jawaban pada papan 40 × 40.')
                    ->schema([
                        Select::make('crossword_direction')
                            ->label('Arah jawaban')
                            ->options([
                                'across' => 'Mendatar',
                                'down' => 'Menurun',
                            ])
                            ->required()
                            ->native(false),
                        TextInput::make('crossword_row')
                            ->label('Baris awal')
                            ->numeric()
                            ->integer()
                            ->required()
                            ->minValue(1)
                            ->maxValue(40),
                        TextInput::make('crossword_column')
                            ->label('Kolom awal')
                            ->numeric()
                            ->integer()
                            ->required()
                            ->minValue(1)
                            ->maxValue(40),
                    ])
                    ->columns(3)
                    ->columnSpanFull()
                    ->visible(fn (): bool => $this->getOwnerRecord()->mode === 'tts'),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('prompt')
            ->columns([
                TextColumn::make('position')
                    ->label('Nomor')
                    ->badge()
                    ->sortable(),
                TextColumn::make('prompt')
                    ->label('Pertanyaan / petunjuk')
                    ->wrap(),
                TextColumn::make('crossword_direction')
                    ->label('Arah')
                    ->formatStateUsing(fn (?string $state): string => match ($state) {
                        'across' => 'Mendatar',
                        'down' => 'Menurun',
                        default => '-',
                    })
                    ->visible(fn (): bool => $this->getOwnerRecord()->mode === 'tts'),
                TextColumn::make('crossword_row')
                    ->label('Baris')
                    ->visible(fn (): bool => $this->getOwnerRecord()->mode === 'tts'),
                TextColumn::make('crossword_column')
                    ->label('Kolom')
                    ->visible(fn (): bool => $this->getOwnerRecord()->mode === 'tts'),
            ])
            ->headerActions([
                CreateAction::make()
                    ->label('Tambah soal'),
            ])
            ->actions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->bulkActions([
                DeleteBulkAction::make(),
            ]);
    }
}
