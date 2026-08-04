<?php

namespace App\Models;

use App\Services\PermissionResolver;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Validation\ValidationException;
use LogicException;

class UserGroup extends Model
{
    use HasFactory;

    protected $fillable = [
        'key',
        'name_ar',
        'name_en',
        'description_ar',
        'description_en',
        'priority',
        'display_style',
        'is_enabled',
        'is_admin_group',
    ];

    protected function casts(): array
    {
        return [
            'priority' => 'integer',
            'is_enabled' => 'boolean',
            'is_system' => 'boolean',
            'is_admin_group' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (UserGroup $group): void {
            if (! preg_match('/^[a-z0-9._-]+$/', (string) $group->key)) {
                throw ValidationException::withMessages(['key' => __('groups.errors.invalid_key')]);
            }

            if ($group->exists && $group->is_system && ! $group->is_enabled) {
                throw ValidationException::withMessages(['is_enabled' => __('groups.errors.system_group_disable')]);
            }
        });

        static::saved(fn (): mixed => app(PermissionResolver::class)->invalidate());
        static::deleted(fn (): mixed => app(PermissionResolver::class)->invalidate());

        static::deleting(function (UserGroup $group): void {
            if ($group->is_system) {
                throw new LogicException(__('groups.errors.system_group_delete'));
            }
        });
    }

    public function getLocalizedName(?string $locale = null): string
    {
        $locale ??= app()->getLocale();

        return $locale === 'en'
            ? ($this->name_en ?: $this->name_ar)
            : ($this->name_ar ?: $this->name_en);
    }

    public function getLocalizedDescription(?string $locale = null): ?string
    {
        $locale ??= app()->getLocale();

        return $locale === 'en'
            ? ($this->description_en ?: $this->description_ar)
            : ($this->description_ar ?: $this->description_en);
    }

    public function primaryUsers(): HasMany
    {
        return $this->hasMany(User::class, 'primary_group_id');
    }

    public function secondaryUsers(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'user_group_user')
            ->using(UserGroupMembership::class)
            ->withTimestamps();
    }

    public function permissions(): HasMany
    {
        return $this->hasMany(GroupPermission::class, 'user_group_id');
    }
}
