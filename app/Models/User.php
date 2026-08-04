<?php

namespace App\Models;

use DateTimeZone;
use App\Services\PermissionResolver;
use Database\Factories\UserFactory;
use Filament\Models\Contracts\FilamentUser;
use Filament\Models\Contracts\HasName as FilamentHasName;
use Filament\Panel;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Laravel\Fortify\Contracts\PasskeyUser;
use Laravel\Fortify\PasskeyAuthenticatable;
use Laravel\Fortify\TwoFactorAuthenticatable;

#[Fillable([
    'name',
    'display_name',
    'username',
    'email',
    'password',
    'avatar_path',
    'locale',
    'timezone',
    'appearance_mode',
])]
#[Hidden([
    'password',
    'remember_token',
    'two_factor_secret',
    'two_factor_recovery_codes',
])]
class User extends Authenticatable implements FilamentUser, FilamentHasName, MustVerifyEmail, PasskeyUser
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, TwoFactorAuthenticatable, PasskeyAuthenticatable;

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'last_login_at' => 'datetime',
            'password' => 'hashed',
            'is_admin' => 'boolean',
            'locale' => 'string',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (User $user): void {
            $user->email = Str::lower(trim((string) $user->email));

            if (filled($user->username)) {
                $user->username = Str::lower(trim((string) $user->username));
            }

            if (! in_array((string) ($user->locale ?: config('locales.default', 'ar')), array_keys(config('locales.supported', [])), true)) {
                throw ValidationException::withMessages(['locale' => __('messages.invalid_locale')]);
            }

            if (! in_array((string) ($user->appearance_mode ?: 'system'), config('appearance.appearance_modes', []), true)) {
                throw ValidationException::withMessages(['appearance_mode' => __('appearance.errors.invalid_mode')]);
            }

            if (! in_array((string) ($user->status ?: 'active'), ['active', 'disabled', 'pending'], true)) {
                throw ValidationException::withMessages(['status' => __('users.errors.invalid_status')]);
            }

            if (filled($user->timezone) && ! in_array((string) $user->timezone, DateTimeZone::listIdentifiers(), true)) {
                throw ValidationException::withMessages(['timezone' => __('users.errors.invalid_timezone')]);
            }

            if ($user->primary_group_id && Schema::hasTable('user_groups')) {
                $isGuestGroup = UserGroup::query()
                    ->whereKey($user->primary_group_id)
                    ->where('key', 'guest')
                    ->exists();

                if ($isGuestGroup) {
                    throw ValidationException::withMessages(['primary_group_id' => __('users.errors.guest_primary_group')]);
                }
            }
        });

        static::saved(function (User $user): void {
            if ($user->wasChanged(['primary_group_id', 'status', 'is_admin'])) {
                app(PermissionResolver::class)->invalidate();
            }
        });

        static::deleted(fn (): mixed => app(PermissionResolver::class)->invalidate());
    }

    public function primaryGroup(): BelongsTo
    {
        return $this->belongsTo(UserGroup::class, 'primary_group_id');
    }

    public function secondaryGroups(): BelongsToMany
    {
        return $this->belongsToMany(UserGroup::class, 'user_group_user')
            ->using(UserGroupMembership::class)
            ->withTimestamps();
    }

    /**
     * @return Collection<int, UserGroup>
     */
    public function effectiveGroups(): Collection
    {
        $this->loadMissing(['primaryGroup', 'secondaryGroups']);

        return collect([$this->primaryGroup])
            ->merge($this->secondaryGroups)
            ->filter(fn (?UserGroup $group): bool => (bool) $group?->is_enabled)
            ->unique('id')
            ->values();
    }

    public function hasPermission(string $permissionKey): bool
    {
        return app(PermissionResolver::class)->hasPermission($this, $permissionKey);
    }

    public function getPermissionValue(string $permissionKey, mixed $default = null): mixed
    {
        return app(PermissionResolver::class)->getPermissionValue($this, $permissionKey, $default);
    }

    public function isActive(): bool
    {
        return ($this->status ?? 'active') === 'active';
    }

    public function isAdminUser(): bool
    {
        if (! $this->isActive()) {
            return false;
        }

        return $this->hasPermission('admin.access') || (bool) $this->is_admin;
    }

    public function canAccessPanel(Panel $panel): bool
    {
        return $panel->getId() === 'admin' && $this->isAdminUser();
    }

    public function getFilamentName(): string
    {
        return $this->display_name ?: $this->name;
    }
}
