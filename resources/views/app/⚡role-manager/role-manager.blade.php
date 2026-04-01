<div>
    <x-header :title="__('Role Manager')" :subtitle="__('Create and manage roles with their permissions.')" separator progress-indicator>
        <x-slot:actions>
            @can('create roles')
                <x-button
                    :label="__('New Role')"
                    icon="o-plus"
                    class="btn-primary"
                    wire:click="openCreate" />
            @endcan
        </x-slot:actions>
    </x-header>

    {{-- Create / Edit Form — wire:show is CSS-only, zero re-render --}}
    <div wire:show="showForm" class="mb-6">
        <x-card :title="$editingRoleId ? __('Edit Role') : __('New Role')" shadow>
            <form wire:submit="save" class="space-y-5 mt-2">

                <x-input
                    :label="__('Role Name')"
                    wire:model="name"
                    :placeholder="__('e.g. manager')"
                    icon="o-shield-check"
                    :error="$errors->first('name')" />

                @can('assign permissions')
                    <div x-data="{
                        allIds: {{ $groupedPermissions->flatten()->pluck('id')->values()->toJson() }},
                        selectAll() { $wire.selectedPermissions = this.allIds; },
                        unselectAll() { $wire.selectedPermissions = []; },
                        selectGroup(ids) {
                            let current = new Set($wire.selectedPermissions.map(Number));
                            ids.forEach(id => current.add(Number(id)));
                            $wire.selectedPermissions = Array.from(current);
                        },
                        unselectGroup(ids) {
                            let idsSet = new Set(ids.map(Number));
                            $wire.selectedPermissions = $wire.selectedPermissions.map(Number).filter(id => !idsSet.has(id));
                        }
                    }">
                        <div class="flex items-center justify-between mb-4 mt-2 border-b border-base-200 pb-2">
                            <p class="text-sm font-bold uppercase tracking-widest text-base-content/70">{{ __('Role Permissions') }}</p>
                            <div class="flex gap-4">
                                <button type="button" @click="selectAll()" class="text-xs font-bold text-success hover:scale-105 transition-transform uppercase tracking-wider">{{ __('Select All') }}</button>
                                <button type="button" @click="unselectAll()" class="text-xs font-bold text-error hover:scale-105 transition-transform uppercase tracking-wider">{{ __('Unselect All') }}</button>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
                            @foreach($groupedPermissions as $module => $permissions)
                                {{-- Group Container --}}
                                <div
                                    x-data="{
                                        groupIds: {{ $permissions->pluck('id')->values()->toJson() }}
                                    }"
                                    class="border border-base-200 hover:border-base-300 transition-colors rounded-xl p-3 bg-base-100 shadow-sm">

                                    <div class="flex items-center justify-between w-full mb-3 pb-2 border-b border-base-200/50">
                                        <div class="flex flex-1 items-center gap-2 text-xs font-bold uppercase tracking-widest text-base-content/60">
                                            <span>{{ $module }}</span>
                                        </div>
                                        <div class="flex gap-2.5">
                                            <button type="button" @click="selectGroup(groupIds)" class="text-[10px] font-bold text-success/80 hover:text-success hover:underline uppercase tracking-wider outline-none rounded" title="Select all in group">{{ __('All') }}</button>
                                            <button type="button" @click="unselectGroup(groupIds)" class="text-[10px] font-bold text-error/80 hover:text-error hover:underline uppercase tracking-wider outline-none rounded" title="Unselect all in group">{{ __('None') }}</button>
                                        </div>
                                    </div>

                                    <div>
                                        <div class="space-y-1.5 pt-1">
                                            @foreach($permissions as $permission)
                                                <label class="flex items-start gap-2 cursor-pointer hover:bg-base-200 rounded-md px-1.5 py-1 transition-colors select-none">
                                                    <input
                                                        type="checkbox"
                                                        wire:model="selectedPermissions"
                                                        value="{{ $permission->id }}"
                                                        class="checkbox checkbox-primary checkbox-xs mt-0.5" />
                                                    <span class="text-sm leading-tight text-base-content/80">{{ str($permission->name)->replaceFirst($module, '')->trim()->ucfirst() ?: ucfirst($permission->name) }}</span>
                                                </label>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endcan

                <div class="flex gap-2 pt-1">
                    <x-button
                        type="submit"
                        :label="$editingRoleId ? __('Update Role') : __('Create Role')"
                        icon="o-check"
                        class="btn-primary btn-sm"
                        spinner="save" />

                    <x-button
                        :label="__('Cancel')"
                        class="btn-ghost btn-sm"
                        wire:click="cancel" />
                </div>
            </form>
        </x-card>
    </div>

    {{-- Roles Table --}}
    <x-card shadow>
        <x-table :headers="[
            ['key' => 'name',        'label' => __('Role')],
            ['key' => 'permissions', 'label' => __('Permissions'), 'sortable' => false],
            ['key' => 'users_count', 'label' => __('Users'),       'sortable' => false],
            ['key' => 'actions',     'label' => '',             'sortable' => false],
        ]" :rows="$roles">

            {{-- Custom cell: role name badge --}}
            @scope('cell_name', $role)
                <span class="badge badge-outline font-mono text-sm">{{ $role->name }}</span>
            @endscope

            {{-- Custom cell: permissions count + Alpine expand --}}
            @scope('cell_permissions', $role)
                <div x-data="{ show: false }">
                    <button
                        type="button"
                        @click="show = !show"
                        class="text-xs text-primary underline underline-offset-2 hover:text-primary-focus">
                        {{ $role->permissions->count() }} {{ trans_choice('permission|permissions', $role->permissions->count()) }}
                    </button>
                    <div x-show="show" x-transition class="flex flex-wrap gap-1 mt-1.5">
                        @forelse($role->permissions->sortBy('name') as $perm)
                            <span class="badge badge-ghost badge-sm">{{ $perm->name }}</span>
                        @empty
                            <span class="text-xs text-base-content/40 italic">{{ __('Bypasses all (super-admin gate)') }}</span>
                        @endforelse
                    </div>
                </div>
            @endscope

            {{-- Custom cell: user count --}}
            @scope('cell_users_count', $role)
                <span class="text-sm font-medium">{{ $role->users()->count() }}</span>
            @endscope

            {{-- Custom cell: action buttons --}}
            @scope('cell_actions', $role)
                <div class="flex items-center justify-end gap-1">
                    @can('edit roles')
                        <x-button
                            icon="o-pencil-square"
                            class="btn-ghost btn-xs"
                            wire:click="openEdit({{ $role->id }})"
                            :tooltip="__('Edit role')" />
                    @endcan

                    @can('delete roles')
                        @unless(in_array($role->name, ['super-admin', 'admin', 'user']))
                            <x-button
                                icon="o-trash"
                                class="btn-ghost btn-xs text-error"
                                wire:click="delete({{ $role->id }})"
                                wire:confirm="{{ __('Delete role') }} '{{ $role->name }}'? {{ __('This cannot be undone.') }}"
                                :tooltip="__('Delete role')" />
                        @endunless
                    @endcan
                </div>
            @endscope

        </x-table>
    </x-card>
</div>
