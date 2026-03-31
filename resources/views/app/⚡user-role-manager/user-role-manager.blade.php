<div>
    <x-header title="User Role Manager" subtitle="Assign and manage roles for each user." separator progress-indicator />

    {{-- Search — debounced, hits server only after 400ms pause --}}
    <div class="mb-5">
        <x-input
            wire:model.live.debounce.400ms="search"
            icon="o-magnifying-glass"
            placeholder="Search by name or email..."
            clearable />
    </div>

    {{-- Role Assignment Panel — wire:show is CSS-only (no re-render) --}}
    <div wire:show="editingUserId !== null" class="mb-6">
        <x-card title="Assign Roles" shadow>
            <div class="mt-2 space-y-1">
                @foreach($allRoles as $role)
                    <label class="flex items-center gap-3 cursor-pointer hover:bg-base-200 rounded-lg px-3 py-2 select-none">
                        <input
                            type="checkbox"
                            wire:model="selectedRoles"
                            value="{{ $role->name }}"
                            class="checkbox checkbox-primary" />
                        <div>
                            <span class="font-mono font-semibold">{{ $role->name }}</span>
                            <span class="text-xs text-base-content/50 ml-2">{{ $role->permissions->count() }} permissions</span>
                        </div>
                    </label>
                @endforeach
            </div>

            <div class="flex gap-2 mt-4">
                <x-button
                    label="Save Roles"
                    icon="o-check"
                    class="btn-primary btn-sm"
                    wire:click="saveRoles"
                    spinner="saveRoles" />

                <x-button
                    label="Cancel"
                    class="btn-ghost btn-sm"
                    wire:click="cancelEdit" />
            </div>
        </x-card>
    </div>

    {{-- Users Table --}}
    <x-card shadow>
        <x-table :headers="[
            ['key' => 'name',   'label' => 'User'],
            ['key' => 'email',  'label' => 'Email',  'sortable' => false],
            ['key' => 'roles',  'label' => 'Roles',  'sortable' => false],
            ['key' => 'action', 'label' => '',        'sortable' => false],
        ]" :rows="$users" with-pagination>

            {{-- Custom cell: avatar + name --}}
            @scope('cell_name', $user)
                <div class="flex items-center gap-3">
                    <div class="avatar placeholder">
                        <div class="bg-primary text-primary-content rounded-full size-9">
                            <span class="text-sm font-bold">
                                {{ strtoupper(substr($user->name, 0, 2)) }}
                            </span>
                        </div>
                    </div>
                    <div>
                        <p class="font-medium leading-tight">{{ $user->name }}</p>
                        <p class="text-xs text-base-content/50">ID #{{ $user->id }}</p>
                    </div>
                </div>
            @endscope

            {{-- Custom cell: email --}}
            @scope('cell_email', $user)
                <span class="text-sm text-base-content/70">{{ $user->email }}</span>
            @endscope

            {{-- Custom cell: role badges --}}
            @scope('cell_roles', $user)
                <div class="flex flex-wrap gap-1">
                    @forelse($user->roles as $role)
                        <span class="badge badge-primary badge-sm font-mono">{{ $role->name }}</span>
                    @empty
                        <span class="badge badge-ghost badge-sm text-base-content/40">no role</span>
                    @endforelse
                </div>
            @endscope

            {{-- Custom cell: assign button --}}
            @scope('cell_action', $user)
                @can('assign roles')
                    <x-button
                        icon="o-shield-check"
                        class="btn-ghost btn-xs"
                        wire:click="openEdit({{ $user->id }})"
                        tooltip="Assign roles" />
                @endcan
            @endscope

        </x-table>
    </x-card>
</div>
