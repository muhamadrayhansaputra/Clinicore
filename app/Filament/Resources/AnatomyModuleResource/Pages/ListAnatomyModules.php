<?php

namespace App\Filament\Resources\AnatomyModuleResource\Pages;

use App\Filament\Resources\AnatomyModuleResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListAnatomyModules extends ListRecords
{
    protected static string $resource = AnatomyModuleResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
