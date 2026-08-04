<?php

namespace App\Services;

use App\Models\GroupPermission;
use App\Models\User;
use App\Models\UserGroup;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;

class PermissionResolver
{
    private const REVISION_KEY = 'it360ai.permissions.revision';

    public function hasPermission(?User $user, string $permissionKey): bool
    {
        if ($user && ! $user->isActive()) {
            return false;
        }

        $resolved = $this->resolveEffectivePermissions($user);

        if ($resolved === [] && $permissionKey === 'public.view_site') {
            return true;
        }

        return (bool) ($resolved[$permissionKey]['allowed'] ?? false);
    }

    public function getPermissionValue(?User $user, string $permissionKey, mixed $default = null): mixed
    {
        if ($user && ! $user->isActive()) {
            return $default;
        }

        $permission = $this->resolveEffectivePermissions($user)[$permissionKey] ?? null;

        if (! ($permission['allowed'] ?? false)) {
            return $default;
        }

        return $permission['value'] ?? true;
    }

    /**
     * Resolution algorithm:
     * - Explicit deny in any effective group wins.
     * - Otherwise any explicit allow grants the permission.
     * - Integer values use the highest allowed value.
     * - String values use the highest-priority allowing group.
     * - Inherit without any allow resolves to denied.
     *
     * @return array<string, array{allowed: bool, value: mixed}>
     */
    public function resolveEffectivePermissions(?User $user): array
    {
        if (! Schema::hasTable('user_groups')
            || ! Schema::hasTable('permissions')
            || ! Schema::hasTable('group_permissions')) {
            return [];
        }

        $groups = $this->effectiveGroups($user);

        if ($groups->isEmpty()) {
            return [];
        }

        $revision = (int) Cache::get(self::REVISION_KEY, 1);
        $identity = $user ? "user:{$user->getKey()}" : 'guest';
        $groupSignature = $groups
            ->sortBy('id')
            ->map(fn (UserGroup $group): string => "{$group->id}:{$group->priority}")
            ->implode('|');

        $cacheKey = 'it360ai.permissions.' . sha1("{$revision}|{$identity}|{$groupSignature}");

        return Cache::remember($cacheKey, now()->addHour(), function () use ($groups): array {
            $groupIds = $groups->pluck('id');

            $rows = GroupPermission::query()
                ->with(['permission', 'group'])
                ->whereIn('user_group_id', $groupIds)
                ->get()
                ->groupBy(fn (GroupPermission $row): string => $row->permission?->key ?? '');

            $effective = [];

            foreach ($rows as $permissionKey => $permissionRows) {
                if ($permissionKey === '') {
                    continue;
                }

                if ($permissionRows->contains(fn (GroupPermission $row): bool => $row->state === 'deny')) {
                    $effective[$permissionKey] = ['allowed' => false, 'value' => null];

                    continue;
                }

                $allowedRows = $permissionRows
                    ->filter(fn (GroupPermission $row): bool => $row->state === 'allow');

                if ($allowedRows->isEmpty()) {
                    $effective[$permissionKey] = ['allowed' => false, 'value' => null];

                    continue;
                }

                $valueType = $allowedRows->first()?->permission?->value_type ?? 'boolean';
                $value = true;

                if ($valueType === 'integer') {
                    $value = $allowedRows
                        ->pluck('value_integer')
                        ->filter(fn ($value): bool => $value !== null)
                        ->max();
                } elseif ($valueType === 'string') {
                    $value = $allowedRows
                        ->sortByDesc(fn (GroupPermission $row): int => (int) ($row->group?->priority ?? 0))
                        ->first(fn (GroupPermission $row): bool => filled($row->value_string))
                        ?->value_string;
                }

                $effective[$permissionKey] = ['allowed' => true, 'value' => $value];
            }

            return $effective;
        });
    }

    /**
     * @return Collection<int, UserGroup>
     */
    public function effectiveGroups(?User $user): Collection
    {
        if ($user) {
            $groups = $user->effectiveGroups();

            if ($groups->isNotEmpty()) {
                return $groups;
            }

            $registered = UserGroup::query()
                ->where('key', 'registered')
                ->where('is_enabled', true)
                ->first();

            return $registered ? collect([$registered]) : collect();
        }

        $guest = UserGroup::query()
            ->where('key', 'guest')
            ->where('is_enabled', true)
            ->first();

        return $guest ? collect([$guest]) : collect();
    }

    public function invalidate(): void
    {
        $revision = (int) Cache::get(self::REVISION_KEY, 1);
        Cache::forever(self::REVISION_KEY, $revision + 1);
    }
}
