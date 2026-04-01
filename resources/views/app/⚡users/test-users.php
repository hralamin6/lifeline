<?php

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Validate;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;
use Mary\Traits\Toast;
use Spatie\Permission\Models\Role;

new
#[Title('Users')]
#[Layout('layouts.app')]
class extends Component
{
    use Toast, WithFileUploads, WithPagination;

    // Component standard state
    public string $search = '';

    // Sort logic
    public array $sortBy = ['column' => 'created_at', 'direction' => 'desc'];

    // UI selections
    public array $selectedUsers = [];

    // Selected filters
    public ?string $roleFilter = '';

    // Form fields
    public ?User $editingUser = null;

    public bool $isEditing = false;

    #[Validate('required|min:3')]
    public string $name = '';

    public string $email = '';

    public string $password = '';

    public array $assignedRoles = [];

    #[Validate('nullable|image|max:2048')]
    public $avatar = null;

    public $avatarUrl = null;

    // Bulk assign form
    public array $bulkAssignRoles = [];

    // Computed properties
    #[Computed]
    public function users()
    {
        return User::query()
            ->with('roles')
            ->when($this->search, fn ($q) => $q->where('name', 'like', "%{$this->search}%")->orWhere('email', 'like', "%{$this->search}%"))
            ->when($this->roleFilter, fn ($query) => $query->whereHas('roles', fn ($q) => $q->where('name', $this->roleFilter)))
            ->orderBy($this->sortBy['column'], $this->sortBy['direction'])
            ->paginate(10);
    }

    #[Computed]
    public function allRoles()
    {
        return Role::all();
    }

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function updatedRoleFilter()
    {
        $this->resetPage();
    }

    public function updatedSortBy()
    {
        $this->resetPage();
    }

    #[Computed]
    public function headers(): array
    {
        return [
            ['key' => 'id', 'label' => '#', 'class' => 'w-1', 'sortable' => false],
            ['key' => 'name', 'label' => 'Name', 'sortable' => true],
            ['key' => 'email', 'label' => 'Email', 'sortable' => true],
            ['key' => 'roles', 'label' => 'Roles', 'sortable' => false],
            ['key' => 'two_factor', 'label' => '2FA', 'sortable' => false],
            ['key' => 'created_at', 'label' => 'Created', 'sortable' => true],
        ];
    }

    // CRUD Methods
    public function save(): void
    {
        $rules = [
            'name' => 'required|min:3',
            'email' => 'required|email|unique:users,email,'.optional($this->editingUser)->id,
            'password' => $this->isEditing ? 'nullable|min:8' : 'required|min:8',
            'avatar' => 'nullable|image|max:2048',
        ];

        $this->validate($rules);

        $data = [
            'name' => $this->name,
            'email' => $this->email,
        ];

        if (! empty($this->password)) {
            $data['password'] = Hash::make($this->password);
        }

        if ($this->isEditing && $this->editingUser) {
            $user = $this->editingUser;
            $user->update($data);
            $this->success('User updated successfully.');
        } else {
            $user = User::create($data);
            $this->success('User created successfully.');
        }

        $user->syncRoles($this->assignedRoles);

        if ($this->avatar) {
            $user->addMedia($this->avatar->getRealPath())
                ->usingName($this->avatar->getClientOriginalName())
                ->toMediaCollection('profile');
        }

        $this->js('document.getElementById("user-modal").close()');
        $this->reset(['editingUser', 'name', 'email', 'password', 'assignedRoles', 'avatar', 'isEditing']);
    }

    public function delete(User $user): void
    {
        if (auth()->id() === $user->id) {
            $this->error('You cannot delete your own account.');

            return;
        }

        $user->delete();
        $this->success('User deleted successfully.');
    }

    // Bulk actions
    public function deleteSelected(): void
    {
        if (in_array(auth()->id(), $this->selectedUsers)) {
            $this->error('Selection contains your own account.');

            return;
        }

        if (count($this->selectedUsers) === 0) {
            return;
        }

        User::whereIn('id', $this->selectedUsers)->delete();
        $this->success(count($this->selectedUsers).' users deleted successfully.');
        $this->reset(['selectedUsers', 'selectAll']);
    }

    #[Js]
    public function openBulkAssignRolesModal(): string
    {
        return <<<'JS'
            if ($wire.selectedUsers.length === 0) {
                return;
            }
            $wire.bulkAssignRoles = [];
            document.getElementById('bulk-roles-modal').showModal();
        JS;
    }

    public function bulkAssignRolesExecute(): void
    {
        if (count($this->selectedUsers) === 0) {
            return;
        }

        $users = User::whereIn('id', $this->selectedUsers)->get();

        foreach ($users as $user) {
            $user->syncRoles($this->bulkAssignRoles);
        }

        $this->success('Roles assigned to '.count($this->selectedUsers).' users.');
        $this->js('document.getElementById("bulk-roles-modal").close()');
        $this->reset(['selectedUsers', 'selectAll', 'bulkAssignRoles']);
    }
};
