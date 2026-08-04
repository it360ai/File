<?php

namespace App\Filament\Resources\PublicNavigationResource\Pages;

use App\Filament\Resources\PublicNavigationResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditPublicNavigation extends EditRecord
{
    protected static string $resource = PublicNavigationResource::class;

    protected function getHeaderActions(): array
    {
        return [DeleteAction::make()];
    }
}
