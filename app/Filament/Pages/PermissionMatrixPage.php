<?php

namespace App\Filament\Pages;

use App\Models\GroupPermission;
use App\Models\Permission;
use App\Models\UserGroup;
use App\Services\PermissionResolver;
use BackedEnum;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class PermissionMatrixPage extends Page
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedTableCells;
    protected string $view = 'filament.pages.permission-matrix-page';

    public ?int $selectedGroupId = null;

    /** @var array<int, array{state: string, value_integer: int|null, value_string: string|null}> */
    public array $states = [];

    public static function canAccess(): bool
    {
        return (bool) auth()->user()?->hasPermission('admin.manage_permissions');
    }

    public static function getNavigationGroup(): ?string { return __('admin.nav.group_users_permissions'); }
    public static function getNavigationLabel(): string { return __('permissions.matrix'); }
    public function getTitle(): string { return __('permissions.matrix'); }

    public function mount(): void
    {
        abort_unless(static::canAccess(), 403);

        $this->selectedGroupId = UserGroup::query()->orderByDesc('priority')->value('id');
        $this->loadStates();
    }

    /** @return Collection<int, UserGroup> */
    public function getGroupsProperty(): Collection
    {
        return UserGroup::query()->where('is_enabled', true)->orderByDesc('priority')->get();
    }

    /** @return Collection<int, Permission> */
    public function getPermissionsProperty(): Collection
    {
        return Permission::query()->orderBy('category')->orderBy('key')->get();
    }

    public function updatedSelectedGroupId(): void
    {
        $this->loadStates();
    }

    public function loadStates(): void
    {
        $this->states = [];

        if (! $this->selectedGroupId) {
            return;
        }

        $existing = GroupPermission::query()
            ->where('user_group_id', $this->selectedGroupId)
            ->get()
            ->keyBy('permission_id');

        foreach ($this->permissions as $permission) {
            $row = $existing->get($permission->id);
            $this->states[$permission->id] = [
                'state' => $row?->state ?? 'inherit',
                'value_integer' => $row?->value_integer,
                'value_string' => $row?->value_string,
            ];
        }
    }

    public function save(): void
    {
        abort_unless(static::canAccess(), 403);

        $this->validate([
            'selectedGroupId' => ['required', 'integer', 'exists:user_groups,id'],
            'states.*.state' => ['required', 'in:inherit,allow,deny'],
            'states.*.value_integer' => ['nullable', 'integer'],
            'states.*.value_string' => ['nullable', 'string', 'max:255'],
        ]);

        DB::transaction(function (): void {
            foreach ($this->permissions as $permission) {
                $state = $this->states[$permission->id] ?? ['state' => 'inherit'];

                GroupPermission::query()->updateOrCreate(
                    [
                        'user_group_id' => $this->selectedGroupId,
                        'permission_id' => $permission->id,
                    ],
                    [
                        'state' => $state['state'],
                        'value_integer' => $permission->value_type === 'integer' ? ($state['value_integer'] ?? null) : null,
                        'value_string' => $permission->value_type === 'string' ? ($state['value_string'] ?? null) : null,
                    ],
                );
            }
        });

        app(PermissionResolver::class)->invalidate();

        Notification::make()->title(__('permissions.saved'))->success()->send();
    }
}
