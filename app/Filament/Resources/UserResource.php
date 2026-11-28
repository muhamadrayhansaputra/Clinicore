<?php

namespace App\Filament\Resources;

use App\Filament\Resources\UserResource\Pages;
use App\Models\User;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Infolists\Components\ImageEntry;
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
                'gameAttempts',
                'gameAttempts as completed_attempts_count' => fn (Builder $query): Builder => $query->whereNotNull('completed_at'),
            ])
            ->withSum('gameAttempts as total_points', 'points');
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
                    ->schema([
                        TextEntry::make('completed_attempts_count')
                            ->label('Permainan selesai'),
                        TextEntry::make('total_points')
                            ->label('Total poin')
                            ->suffix(' PTS'),
                    ])
                    ->columns(2),
            ]);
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
                    ->label('Total PTS')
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
