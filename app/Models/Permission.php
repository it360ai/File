<?php

namespace App\Models;

use App\Services\PermissionResolver;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Validation\ValidationException;
use LogicException;

class Permission extends Model
{
    use HasFactory;

    protected $fillable = [
        'category',
        'key',
        'title_ar',
        'title_en',
        'description_ar',
        'description_en',
        'value_type',
    ];

    protected function casts(): array
    {
        return [
            'is_system' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (Permission $permission): void {
            if (! preg_match('/^[a-z0-9._-]+$/', (string) $permission->key)) {
                throw ValidationException::withMessages(['key' => __('permissions.errors.invalid_key')]);
            }

            if (! in_array($permission->value_type, ['boolean', 'integer', 'string'], true)) {
                throw ValidationException::withMessages(['value_type' => __('permissions.errors.invalid_value_type')]);
            }
        });

        static::saved(fn (): mixed => app(PermissionResolver::class)->invalidate());
        static::deleted(fn (): mixed => app(PermissionResolver::class)->invalidate());

        static::deleting(function (Permission $permission): void {
            if ($permission->is_system) {
                throw new LogicException(__('permissions.errors.system_permission_delete'));
            }
        });
    }

    public function getLocalizedTitle(?string $locale = null): string
    {
        $locale ??= app()->getLocale();

        return $locale === 'en'
            ? ($this->title_en ?: $this->title_ar)
            : ($this->title_ar ?: $this->title_en);
    }

    public function getLocalizedDescription(?string $locale = null): ?string
    {
        $locale ??= app()->getLocale();

        return $locale === 'en'
            ? ($this->description_en ?: $this->description_ar)
            : ($this->description_ar ?: $this->description_en);
    }

    public function groupPermissions(): HasMany
    {
        return $this->hasMany(GroupPermission::class);
    }
}
