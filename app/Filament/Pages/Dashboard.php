<?php

namespace App\Filament\Pages;

use Filament\Pages\Dashboard as BaseDashboard;

class Dashboard extends BaseDashboard
{
    public static function canAccess(): bool
    {
        return (bool) auth()->user()?->hasPermission('admin.view_dashboard');
    }

    public function getTitle(): string
    {
        return __('admin.dashboard.title');
    }
}
