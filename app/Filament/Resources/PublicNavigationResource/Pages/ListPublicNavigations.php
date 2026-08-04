<?php

namespace App\Filament\Resources\PublicNavigationResource\Pages;

use App\Filament\Resources\PublicNavigationResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListPublicNavigations extends ListRecords
{
    protected static string $resource = PublicNavigationResource::class;

    protected function getHeaderActions(): array
    {
        return [CreateAction::make()];
    }
}
