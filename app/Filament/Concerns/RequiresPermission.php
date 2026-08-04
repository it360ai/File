<?php

namespace App\Filament\Concerns;

use Illuminate\Database\Eloquent\Model;

trait RequiresPermission
{
    protected static function hasRequiredPermission(): bool
    {
        return (bool) auth()->user()?->hasPermission(static::$requiredPermission);
    }

    public static function canViewAny(): bool
    {
        return static::hasRequiredPermission();
    }

    public static function canCreate(): bool
    {
        return static::hasRequiredPermission();
    }

    public static function canEdit(Model $record): bool
    {
        return static::hasRequiredPermission();
    }

    public static function canDelete(Model $record): bool
    {
        return static::hasRequiredPermission();
    }

    public static function canDeleteAny(): bool
    {
        return static::hasRequiredPermission();
    }
}
