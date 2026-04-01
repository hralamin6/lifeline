<div x-data="{
    selectAll: false,
    selected: [],
    toggleAll() {
        if (this.selectAll) {
            this.selected = Array.from(document.querySelectorAll('.user-checkbox')).map(el => parseInt(el.value));
        } else {
            this.selected = [];
        }
    },
    bulkDelete() {
        $wire.selectedUsers = this.selected;
        $wire.deleteSelected();
        this.selected = [];
        this.selectAll = false;
    },
    bulkAssignRoles() {
        $wire.selectedUsers = this.selected;
        $wire.openBulkAssignRolesModal();
        document.getElementById('bulk-roles-modal').showModal();
    }
}" class="container">
    <!-- HEADER -->
    <x-header title="{{ __('User Management') }}" separator progress-indicator>
        <x-slot:middle class="hidden md:flex relative pb-4 md:pb-0">
            <!-- Search -->
            <x-input placeholder="{{ __('Search users...') }}" wire:model.live.debounce.500ms="search" clearable icon="o-magnifying-glass" />
        </x-slot:middle>
        <x-slot:actions class="flex items-center gap-2">
            <!-- Filter by Role -->
            <x-select
                wire:model.live="roleFilter"
                :options="$this->allRoles"
                option-label="name"
                option-value="name"
                placeholder="{{ __('All roles') }}"
                class="select-sm min-w-[130px]"
            />
            <x-button label="{{ __('Create User') }}" @click="document.getElementById('user-modal').showModal(); $wire.create()" responsive icon="o-plus" class="btn-primary flex-shrink-0" />
        </x-slot:actions>
    </x-header>

    <!-- BULK ACTIONS BAR (Shows when items are selected) -->
    <div x-show="selected.length > 0" class="flex flex-wrap items-center gap-3 p-3 bg-base-200/50 outline outline-2 outline-base-content/10 border border-base-content/5 rounded-lg mb-4 shadow-sm">
        <span class="font-bold text-sm ml-2" x-text="selected.length + ' {{ __('selected') }}'"></span>

        <x-button label="{{ __('Assign Roles') }}" @click="bulkAssignRoles()" icon="o-shield-check" class="btn-sm btn-outline bg-base-100" />
        <x-button label="{{ __('Delete') }}" @click="bulkDelete()" icon="o-trash" class="btn-sm btn-error" />

        <x-button label="{{ __('Cancel') }}" @click="selectAll = false; selected = []" class="btn-sm btn-ghost ml-auto" />
    </div>

    <!-- TABLE -->
    <x-card class="!p-0" shadow>
        <x-table :headers="$this->headers" :rows="$this->users" :sort-by="$sortBy" with-pagination class="!m-0">

            @scope('header_id', $header)
                <x-checkbox x-model="selectAll" @change="toggleAll()" class="checkbox-sm" />
            @endscope

            @scope('cell_id', $user)
                <x-checkbox x-model="selected" value="{{ $user->id }}" class="checkbox-sm user-checkbox" />
            @endscope

            @scope('cell_name', $user)
                <div class="flex items-center gap-3">
                    <div class="avatar">
                        <div class="w-8 h-8 rounded-full bg-base-300">
                            <img src="{{ $user->avatar_url }}" alt="{{ $user->name }}" class="object-cover" />
                        </div>
                    </div>
                    <span>{{ $user->name }}</span>
                </div>
            @endscope

            @scope('cell_roles', $user)
                <div class="flex flex-wrap gap-1">
                    @foreach($user->roles as $role)
                        <x-badge value="{{ $role->name }}" class="badge-neutral badge-sm shadow-sm" />
                    @endforeach
                    @if($user->roles->isEmpty())
                        <span class="text-xs opacity-50">{{ __('No roles') }}</span>
                    @endif
                </div>
            @endscope

            @scope('cell_two_factor', $user)
                @if($user->hasTwoFactorEnabled())
                    <x-badge value="{{ __('Enabled') }}" class="badge-success badge-sm shadow-sm" icon="o-check-circle" />
                @else
                    <span class="text-xs opacity-50">{{ __('Off') }}</span>
                @endif
            @endscope

            @scope('cell_created_at', $user)
                <span class="text-xs text-base-content/70 whitespace-nowrap">{{ $user->created_at->format('M j, Y') }}</span>
            @endscope

            @scope('actions', $user)
                <div class="flex items-center gap-0">
                    <x-button
                        icon="o-pencil"
                        @click="
                            const data = JSON.parse(atob('{{ base64_encode($user->append('avatar_url')->toJson()) }}'));
                            $wire.editingUser = data.id;
                            $wire.name = data.name;
                            $wire.email = data.email;
                            $wire.password = '';
                            $wire.assignedRoles = data.roles ? data.roles.map(r => r.name) : [];
                            $wire.avatarUrl = data.avatar_url;
                            $wire.isEditing = true;
                            document.getElementById('user-modal').showModal();
                        "
                        class="btn-ghost btn-sm btn-circle text-primary"
                    />
                    <x-button icon="o-trash" wire:click="delete({{ $user->id }})" wire:confirm="{{ __('Are you sure?') }}" class="btn-ghost btn-sm btn-circle text-error" spinner="delete({{ $user->id }})" />
                </div>
            @endscope

            <x-slot:empty>
                <div class="py-10 text-center flex flex-col items-center justify-center">
                    <x-icon name="o-users" class="w-12 h-12 text-base-content/20 mb-3" />
                    <p class="text-lg font-medium">{{ __('No users found.') }}</p>
                </div>
            </x-slot:empty>
        </x-table>
    </x-card>

    <!-- CREATE/EDIT MODAL -->
    <dialog id="user-modal" class="modal" wire:ignore.self>
        <div class="modal-box w-11/12 max-w-2xl bg-base-100">
            <h3 class="font-bold text-lg mb-5"><span x-text="$wire.isEditing ? '{{ __('Edit User') }}' : '{{ __('Create New User') }}'"></span></h3>

            <x-form wire:submit.prevent="save" id="user-form">

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5 mb-2">
                    <!-- Left Column -->
                    <div class="space-y-4">
                        <x-input label="{{ __('Name') }}" wire:model="name" icon="o-user" required />
                        <x-input label="{{ __('Email') }}" type="email" wire:model="email" icon="o-envelope" required />

                        <!-- Password field -->
                        <x-input label="{{ __('Password') }}" type="password" wire:model="password" icon="o-key" :hint="$isEditing ? __('Leave blank to keep current password') : ''" />
                    </div>

                    <!-- Right Column -->
                    <div class="space-y-4">
                        <x-choices-offline
                            label="{{ __('Roles') }}"
                            wire:model="assignedRoles"
                            :options="$this->allRoles"
                            option-label="name"
                            option-value="name"
                            searchable
                            multiple />

                        <div class="form-control w-full mt-4">
                            <label class="label"><span class="label-text font-semibold">{{ __('Avatar') }}</span></label>
                            <div class="flex items-center gap-4 relative">
                                <!-- Preview -->
                                <div class="avatar shadow-sm border border-base-300 rounded-full shrink-0">
                                    <div class="w-16 h-16 rounded-full bg-base-200 flex items-center justify-center">
                                        @if($avatar)
                                            <img src="{{ $avatar->temporaryUrl() }}" class="object-cover" />
                                        @elseif($avatarUrl)
                                            <img src="{{ $avatarUrl }}" class="object-cover" />
                                        @else
                                            <x-icon name="o-photo" class="w-8 h-8 text-base-content/30" />
                                        @endif
                                    </div>
                                </div>
                                <div class="flex-1">
                                    <x-file wire:model="avatar" accept="image/png, image/jpeg, image/webp" class="file-input-bordered file-input-sm w-full" />
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <x-slot:actions class="mt-8">
                    <x-button label="{{ __('Cancel') }}" onclick="document.getElementById('user-modal').close()" />
                    <x-button label="{{ __('Save User') }}" type="submit" class="btn-primary" icon="o-check" spinner="save" />
                </x-slot:actions>
            </x-form>
        </div>
        <form method="dialog" class="modal-backdrop">
            <button>{{ __('close') }}</button>
        </form>
    </dialog>

    <!-- BULK ROLES MODAL -->
    <dialog id="bulk-roles-modal" class="modal" wire:ignore.self>
        <div class="modal-box bg-base-100 w-11/12 max-w-sm">
            <h3 class="font-bold text-lg mb-4">{{ __('Bulk Assign Roles') }}</h3>
            <p class="text-sm opacity-70 mb-5">{{ __('You are modifying roles for :count users. This will completely replace their existing roles with your selection below.', ['count' => count($selectedUsers)]) }}</p>

            <x-form wire:submit="bulkAssignRolesExecute">
                <x-select
                    label="{{ __('Roles Setup') }}"
                    wire:model="bulkAssignRoles"
                    :options="$this->allRoles" />

                <x-slot:actions>
                    <x-button label="{{ __('Cancel') }}" onclick="document.getElementById('bulk-roles-modal').close()" />
                    <x-button label="{{ __('Apply Actions') }}" type="submit" class="btn-primary" icon="o-check" spinner="bulkAssignRolesExecute" />
                </x-slot:actions>
            </x-form>
        </div>
        <form method="dialog" class="modal-backdrop">
            <button>{{ __('close') }}</button>
        </form>
    </dialog>
</div>
