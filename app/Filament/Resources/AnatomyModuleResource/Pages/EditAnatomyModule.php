<?php

namespace App\Filament\Resources\AnatomyModuleResource\Pages;

use App\Filament\Resources\AnatomyModuleResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditAnatomyModule extends EditRecord
{
    protected static string $resource = AnatomyModuleResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
