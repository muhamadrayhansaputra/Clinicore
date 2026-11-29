<?php

namespace App\Filament\Resources;

use App\Filament\Resources\UserResource\Pages;
use App\Models\GameAttempt;
use App\Models\GameLevel;
use App\Models\User;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\Section as InfolistSection;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Infolist;
use Filament\Resources\Resource;
use Filament\Tables\Actions\BulkActionGroup;
use Filament\Tables\Actions\DeleteBulkAction;
use Filament\Tables\Actions\EditAction;
use Filament\Tables\Actions\ViewAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

class UserResource extends Resource
{
    protected static ?string $model = User::class;

    protected static ?string $navigationIcon = 'heroicon-o-users';

    protected static ?string $navigationLabel = 'Akun pemain';

    protected static ?string $modelLabel = 'akun pemain';

    protected static ?string $pluralModelLabel = 'akun pemain';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Profil pemain')
                    ->schema([
                        TextInput::make('username')
                            ->label('Username')
                            ->required()
                            ->alphaDash()
                            ->maxLength(32)
                            ->unique(ignoreRecord: true),
                        TextInput::make('email')
                            ->label('Email')
                            ->email()
                            ->required()
                            ->maxLength(255)
                            ->unique(ignoreRecord: true),
                        FileUpload::make('profile_picture_path')
                            ->label('Foto profil')
                            ->image()
                            ->disk('public')
                            ->directory('profile-pictures')
                            ->maxSize(2048),
                        TextInput::make('password')
                            ->label('Password')
                            ->password()
                            ->revealable()
                            ->minLength(8)
                            ->required(fn (string $operation): bool => $operation === 'create')
                            ->dehydrated(fn (?string $state): bool => filled($state))
                            ->confirmed(),
                        TextInput::make('password_confirmation')
                            ->label('Konfirmasi password')
                            ->password()
                            ->revealable()
                            ->required(fn (string $operation): bool => $operation === 'create')
                            ->dehydrated(false),
                    ])
                    ->columns(2),
            ]);
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->withCount([
                'gameAttempts as completed_attempts_count' => fn (Builder $query): Builder => $query->whereNotNull('completed_at'),
            ])
            ->addSelect([
                'total_points' => GameLevel::query()
                    ->selectRaw('COALESCE(SUM((SELECT MAX(game_attempts.points) FROM game_attempts WHERE game_attempts.game_level_id = game_levels.id AND game_attempts.user_id = users.id AND game_attempts.completed_at IS NOT NULL)), 0)'),
            ]);
    }

    public static function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                InfolistSection::make('Profil akun')
                    ->schema([
                        ImageEntry::make('profile_picture_path')
                            ->label('Foto profil')
                            ->disk('public')
                            ->circular(),
                        TextEntry::make('username')
                            ->label('Username'),
                        TextEntry::make('email')
                            ->label('Email'),
                        TextEntry::make('created_at')
                            ->label('Tanggal bergabung')
                            ->dateTime('d M Y H:i'),
                    ])
                    ->columns(2),
                InfolistSection::make('Ringkasan permainan')
                    ->description('Setiap baris merangkum satu mode dan level. Jumlah percobaan mencakup sesi yang belum selesai; skor hanya dihitung dari sesi selesai.')
                    ->schema([
                        RepeatableEntry::make('game_progress')
                            ->state(fn (User $record): array => self::getGameProgress($record))
                            ->schema([
                                TextEntry::make('mode')
                                    ->label('Mode'),
                                TextEntry::make('level')
                                    ->label('Level'),
                                TextEntry::make('best_score')
                                    ->label('Skor terbaik')
                                    ->badge()
                                    ->color('success'),
                                TextEntry::make('attempt_count')
                                    ->label('Jumlah percobaan'),
                                TextEntry::make('first_attempt_score')
                                    ->label('Skor percobaan pertama'),
                            ])
                            ->columns(5)
                            ->contained(false)
                            ->placeholder('Belum ada percobaan permainan.'),
                    ])
                    ->columns(1),
            ]);
    }

    /**
     * @return array<int, array{
     *     mode: string,
     *     level: string,
     *     best_score: string,
     *     attempt_count: int,
     *     first_attempt_score: string
     * }>
     */
    private static function getGameProgress(User $record): array
    {
        return $record->gameAttempts()
            ->select(['id', 'user_id', 'game_level_id', 'points', 'started_at', 'completed_at'])
            ->with('gameLevel:id,mode,level_number')
            ->orderBy('started_at')
            ->orderBy('id')
            ->get()
            ->groupBy('game_level_id')
            ->map(function (Collection $attempts): array {
                /** @var GameAttempt $firstAttempt */
                $firstAttempt = $attempts->first();
                $completedAttempts = $attempts->filter(
                    fn (GameAttempt $attempt): bool => $attempt->completed_at !== null,
                );
                $bestScore = $completedAttempts->max('points');

                return [
                    'mode' => match ($firstAttempt->gameLevel->mode) {
                        'kuis' => 'Kuis',
                        'tts' => 'Teka-Teki Silang',
                        'memory' => 'Memory Card',
                        default => $firstAttempt->gameLevel->mode,
                    },
                    'level' => 'Level '.$firstAttempt->gameLevel->level_number,
                    'best_score' => $bestScore === null ? 'Belum ada skor' : $bestScore.' PTS',
                    'attempt_count' => $attempts->count(),
                    'first_attempt_score' => $firstAttempt->completed_at === null
                        ? 'Belum selesai'
                        : $firstAttempt->points.' PTS',
                ];
            })
            ->values()
            ->all();
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('profile_picture_path')
                    ->label('Foto')
                    ->disk('public')
                    ->circular(),
                TextColumn::make('username')
                    ->label('Username')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('email')
                    ->label('Email')
                    ->searchable(),
                TextColumn::make('completed_attempts_count')
                    ->label('Permainan selesai')
                    ->sortable(),
                TextColumn::make('total_points')
                    ->label('Total PTS terbaik')
                    ->sortable(),
                TextColumn::make('created_at')
                    ->label('Terdaftar')
                    ->dateTime('d M Y')
                    ->sortable(),
            ])
            ->filters([])
            ->actions([
                ViewAction::make()
                    ->label('Detail'),
                EditAction::make(),
            ])
            ->bulkActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('created_at', 'desc');
    }

    public static function getRelations(): array
    {
        return [
            UserResource\RelationManagers\GameAttemptsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListUsers::route('/'),
            'create' => Pages\CreateUser::route('/create'),
            'view' => Pages\ViewUser::route('/{record}'),
            'edit' => Pages\EditUser::route('/{record}/edit'),
        ];
    }
}
