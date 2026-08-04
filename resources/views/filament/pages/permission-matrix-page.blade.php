<x-filament-panels::page>
    <div class="space-y-6">
        <x-filament::section>
            <x-slot name="heading">{{ __('permissions.matrix') }}</x-slot>
            <x-slot name="description">{{ __('permissions.matrix_description') }}</x-slot>

            <div class="max-w-xl">
                <label class="mb-2 block text-sm font-medium">{{ __('permissions.select_group') }}</label>
                <select wire:model.live="selectedGroupId" class="fi-select-input block w-full rounded-lg border-gray-300 bg-white text-gray-950 shadow-sm dark:border-white/10 dark:bg-white/5 dark:text-white">
                    @foreach ($this->groups as $group)
                        <option value="{{ $group->id }}">{{ $group->getLocalizedName() }}</option>
                    @endforeach
                </select>
            </div>
        </x-filament::section>

        @foreach ($this->permissions->groupBy('category') as $category => $permissions)
            <x-filament::section>
                <x-slot name="heading">{{ __('permissions.categories.' . $category) }}</x-slot>

                <div class="divide-y divide-gray-200 dark:divide-white/10">
                    @foreach ($permissions as $permission)
                        <div class="grid gap-4 py-5 md:grid-cols-[minmax(0,1fr)_220px_220px] md:items-center">
                            <div>
                                <div class="font-medium text-gray-950 dark:text-white">{{ $permission->getLocalizedTitle() }}</div>
                                <div class="mt-1 text-sm text-gray-500 dark:text-gray-400">{{ $permission->getLocalizedDescription() }}</div>
                                <code class="mt-2 inline-block text-xs text-gray-500">{{ $permission->key }}</code>
                            </div>

                            <select wire:model="states.{{ $permission->id }}.state" class="fi-select-input block w-full rounded-lg border-gray-300 bg-white text-gray-950 shadow-sm dark:border-white/10 dark:bg-white/5 dark:text-white">
                                <option value="inherit">{{ __('permissions.states.inherit') }}</option>
                                <option value="allow">{{ __('permissions.states.allow') }}</option>
                                <option value="deny">{{ __('permissions.states.deny') }}</option>
                            </select>

                            @if ($permission->value_type === 'integer')
                                <input type="number" wire:model="states.{{ $permission->id }}.value_integer" class="fi-input block w-full rounded-lg border-gray-300 bg-white text-gray-950 shadow-sm dark:border-white/10 dark:bg-white/5 dark:text-white" />
                            @elseif ($permission->value_type === 'string')
                                <input type="text" wire:model="states.{{ $permission->id }}.value_string" class="fi-input block w-full rounded-lg border-gray-300 bg-white text-gray-950 shadow-sm dark:border-white/10 dark:bg-white/5 dark:text-white" />
                            @else
                                <span></span>
                            @endif
                        </div>
                    @endforeach
                </div>
            </x-filament::section>
        @endforeach

        <div class="flex justify-end">
            <x-filament::button wire:click="save" icon="heroicon-o-check">{{ __('permissions.save_matrix') }}</x-filament::button>
        </div>
    </div>
</x-filament-panels::page>
