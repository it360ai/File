<?php

namespace App\Models;

use App\Services\PermissionResolver;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Validation\ValidationException;

class GroupPermission extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_group_id',
        'permission_id',
        'state',
        'value_integer',
        'value_string',
    ];

    protected function casts(): array
    {
        return [
            'value_integer' => 'integer',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (GroupPermission $groupPermission): void {
            if (! in_array($groupPermission->state, ['inherit', 'allow', 'deny'], true)) {
                throw ValidationException::withMessages([
                    'state' => __('permissions.errors.invalid_state'),
                ]);
            }

            if ($groupPermission->state !== 'allow') {
                $groupPermission->value_integer = null;
                $groupPermission->value_string = null;
            }
        });

        static::saved(fn (): mixed => app(PermissionResolver::class)->invalidate());
        static::deleted(fn (): mixed => app(PermissionResolver::class)->invalidate());
    }

    public function group(): BelongsTo
    {
        return $this->belongsTo(UserGroup::class, 'user_group_id');
    }

    public function permission(): BelongsTo
    {
        return $this->belongsTo(Permission::class);
    }
}
