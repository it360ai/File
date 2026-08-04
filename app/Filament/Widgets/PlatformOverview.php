<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\PageResource;
use App\Filament\Resources\UserGroupResource;
use App\Filament\Resources\UserResource;
use App\Models\Page;
use App\Models\User;
use App\Models\UserGroup;
use Filament\Support\Icons\Heroicon;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Facades\Schema;

class PlatformOverview extends StatsOverviewWidget
{
    protected function getHeading(): ?string { return __('admin.dashboard.title'); }
    protected function getDescription(): ?string { return __('admin.dashboard.overview'); }

    public static function canView(): bool
    {
        return (bool) auth()->user()?->hasPermission('admin.view_dashboard');
    }

    protected function getStats(): array
    {
        return [
            Stat::make(__('admin.dashboard.total_users'), Schema::hasTable('users') ? User::query()->count() : 0)
                ->icon(Heroicon::OutlinedUsers)->url(UserResource::canViewAny() ? UserResource::getUrl() : null),
            Stat::make(__('admin.dashboard.active_users'), Schema::hasColumn('users', 'status') ? User::query()->where('status', 'active')->count() : 0)
                ->icon(Heroicon::OutlinedUserCircle),
            Stat::make(__('admin.dashboard.total_groups'), Schema::hasTable('user_groups') ? UserGroup::query()->count() : 0)
                ->icon(Heroicon::OutlinedUserGroup)->url(UserGroupResource::canViewAny() ? UserGroupResource::getUrl() : null),
            Stat::make(__('admin.dashboard.published_pages'), Schema::hasTable('pages') ? Page::query()->published()->count() : 0)
                ->icon(Heroicon::OutlinedDocumentText)->url(PageResource::canViewAny() ? PageResource::getUrl() : null),
        ];
    }
}
