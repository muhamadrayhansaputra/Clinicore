<?php

namespace App\Filament\Resources;

use App\Filament\Resources\AnatomyModuleResource\Forms\Components\HotspotPositionPicker;
use App\Filament\Resources\AnatomyModuleResource\Pages;
use App\Models\AnatomyModule;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables\Actions\BulkActionGroup;
use Filament\Tables\Actions\DeleteBulkAction;
use Filament\Tables\Actions\EditAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class AnatomyModuleResource extends Resource
{
    protected static ?string $model = AnatomyModule::class;

    protected static ?string $navigationIcon = 'heroicon-o-cube';

    protected static ?string $navigationLabel = 'Modul 3D';

    protected static ?string $modelLabel = 'modul 3D';

    protected static ?string $pluralModelLabel = 'modul 3D';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Konten modul')
                    ->schema([
                        TextInput::make('title')
                            ->label('Nama organ')
                            ->required()
                            ->maxLength(255),
                        TextInput::make('latin_name')
                            ->label('Nama Latin organ')
                            ->maxLength(255),
                        TextInput::make('slug')
                            ->label('URL slug')
                            ->required()
                            ->alphaDash()
                            ->unique(ignoreRecord: true)
                            ->maxLength(255),
                        Textarea::make('description')
                            ->label('Deskripsi organ')
                            ->required()
                            ->rows(3)
                            ->columnSpanFull(),
                        FileUpload::make('model_path')
                            ->label('Model 3D (.glb)')
                            ->live()
                            ->disk('public')
                            ->directory('anatomy-models')
                            ->acceptedFileTypes(['model/gltf-binary'])
                            ->mimeTypeMap(['glb' => 'model/gltf-binary'])
                            ->rules(['extensions:glb'])
                            ->maxSize(12288)
                            ->required()
                            ->helperText('Unggah model GLB maksimal 12 MB.'),
                        FileUpload::make('image_path')
                            ->label('Gambar model')
                            ->image()
                            ->disk('public')
                            ->directory('anatomy-images')
                            ->maxSize(5120)
                            ->helperText('Unggah gambar pendukung maksimal 5 MB.'),
                        Repeater::make('extra_descriptions')
                            ->label('Deskripsi tambahan')
                            ->schema([
                                Textarea::make('description')
                                    ->label('Deskripsi tambahan')
                                    ->required()
                                    ->rows(3)
                                    ->columnSpanFull(),
                                FileUpload::make('image_path')
                                    ->label('Gambar (opsional)')
                                    ->image()
                                    ->disk('public')
                                    ->directory('anatomy-descriptions')
                                    ->maxSize(5120)
                                    ->helperText('Gambar bersifat opsional, maksimal 5 MB.')
                                    ->columnSpanFull(),
                            ])
                            ->defaultItems(0)
                            ->maxItems(20)
                            ->addActionLabel('Tambah deskripsi')
                            ->columnSpanFull(),
                        Repeater::make('information_rows')
                            ->label('Tabel informasi model 3D')
                            ->schema([
                                TextInput::make('name')
                                    ->label('Nama')
                                    ->required()
                                    ->maxLength(255),
                                TextInput::make('latin_name')
                                    ->label('Nama Latin')
                                    ->maxLength(255),
                                Textarea::make('function')
                                    ->label('Fungsi')
                                    ->required()
                                    ->rows(2)
                                    ->maxLength(1000),
                            ])
                            ->columns(3)
                            ->defaultItems(0)
                            ->maxItems(50)
                            ->addActionLabel('Tambah baris tabel model')
                            ->helperText('Nomor baris dibuat otomatis.')
                            ->columnSpanFull(),
                        Toggle::make('is_published')
                            ->label('Publikasikan modul')
                            ->default(false),
                    ])
                    ->columns(2),
                Section::make('Hotspot dan informasi')
                    ->description('Setiap hotspot memiliki gambar dan tabel informasi tersendiri. Nomor baris tabel dibuat otomatis.')
                    ->schema([
                        Repeater::make('hotspots')
                            ->label('Titik hotspot')
                            ->schema([
                                TextInput::make('title')
                                    ->label('Nama')
                                    ->required()
                                    ->maxLength(255),
                                TextInput::make('latin_name')
                                    ->label('Nama Latin')
                                    ->maxLength(255),
                                Textarea::make('description')
                                    ->label('Deskripsi')
                                    ->required()
                                    ->rows(3),
                                Textarea::make('function')
                                    ->label('Fungsi')
                                    ->required()
                                    ->rows(3),
                                Textarea::make('fact')
                                    ->label('Fakta unik')
                                    ->rows(3),
                                FileUpload::make('image_path')
                                    ->label('Gambar hotspot')
                                    ->image()
                                    ->disk('public')
                                    ->directory('anatomy-hotspots')
                                    ->maxSize(5120)
                                    ->columnSpanFull(),
                                Repeater::make('information_rows')
                                    ->label('Tabel informasi hotspot')
                                    ->schema([
                                        TextInput::make('name')
                                            ->label('Nama')
                                            ->required()
                                            ->maxLength(255),
                                        TextInput::make('latin_name')
                                            ->label('Nama Latin')
                                            ->maxLength(255),
                                        Textarea::make('function')
                                            ->label('Fungsi')
                                            ->required()
                                            ->rows(2)
                                            ->maxLength(1000),
                                    ])
                                    ->columns(3)
                                    ->defaultItems(0)
                                    ->maxItems(50)
                                    ->addActionLabel('Tambah baris tabel hotspot')
                                    ->helperText('Nomor baris dibuat otomatis.')
                                    ->columnSpanFull(),
                                HotspotPositionPicker::make('hotspot_picker')
                                    ->label('Lokasi hotspot')
                                    ->dehydrated(false)
                                    ->columnSpanFull(),
                                Hidden::make('position_x')
                                    ->default(0)
                                    ->required()
                                    ->rule('numeric'),
                                Hidden::make('position_y')
                                    ->default(0)
                                    ->required()
                                    ->rule('numeric'),
                                Hidden::make('position_z')
                                    ->default(0)
                                    ->required()
                                    ->rule('numeric'),
                                Hidden::make('position_space'),
                            ])
                            ->columns(2)
                            ->defaultItems(1)
                            ->minItems(1)
                            ->maxItems(50)
                            ->collapsible()
                            ->itemLabel(fn (array $state): ?string => $state['title'] ?? null)
                            ->columnSpanFull(),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('image_path')
                    ->label('Gambar')
                    ->disk('public')
                    ->square(),
                TextColumn::make('title')
                    ->label('Judul')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('slug')
                    ->label('Slug')
                    ->searchable(),
                TextColumn::make('hotspots')
                    ->label('Jumlah hotspot')
                    ->state(fn (AnatomyModule $record): int => count($record->hotspots ?? []))
                    ->badge(),
                IconColumn::make('is_published')
                    ->label('Dipublikasikan')
                    ->boolean(),
                TextColumn::make('updated_at')
                    ->label('Diperbarui')
                    ->dateTime('d M Y')
                    ->sortable(),
            ])
            ->filters([
                TernaryFilter::make('is_published')
                    ->label('Status publikasi'),
            ])
            ->actions([
                EditAction::make(),
            ])
            ->bulkActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListAnatomyModules::route('/'),
            'create' => Pages\CreateAnatomyModule::route('/create'),
            'edit' => Pages\EditAnatomyModule::route('/{record}/edit'),
        ];
    }
}
