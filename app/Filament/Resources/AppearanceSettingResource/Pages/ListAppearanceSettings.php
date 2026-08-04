<?php

namespace App\Filament\Resources\AppearanceSettingResource\Pages;

use App\Filament\Resources\AppearanceSettingResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListAppearanceSettings extends ListRecords
{
    protected static string $resource = AppearanceSettingResource::class;

    protected function getHeaderActions(): array
    {
        return [CreateAction::make()];
    }
}
