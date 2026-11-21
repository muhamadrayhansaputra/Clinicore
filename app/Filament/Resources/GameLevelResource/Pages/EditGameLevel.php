<?php

namespace App\Filament\Resources\GameLevelResource\Pages;

use App\Filament\Resources\GameLevelResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditGameLevel extends EditRecord
{
    protected static string $resource = GameLevelResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
