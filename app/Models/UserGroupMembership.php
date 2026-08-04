<?php

namespace App\Models;

use App\Services\PermissionResolver;
use Illuminate\Database\Eloquent\Relations\Pivot;

class UserGroupMembership extends Pivot
{
    public $incrementing = true;

    protected $table = 'user_group_user';

    protected static function booted(): void
    {
        static::saved(fn (): mixed => app(PermissionResolver::class)->invalidate());
        static::deleted(fn (): mixed => app(PermissionResolver::class)->invalidate());
    }
}
