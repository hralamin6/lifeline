<?php

use Illuminate\Support\Collection;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Mary\Traits\Toast;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

new
#[Title('Role Manager')]
#[Layout('layouts.app')]
class extends Component
{
    use Toast;

    // ── Form state ────────────────────────────────────────────────────────
    public string $name = '';

    /** @var list<int> */
    public array $selectedPermissions = [];

    public ?int $editingRoleId = null;

    public bool $showForm = false;

    // ── Authorization ─────────────────────────────────────────────────────

    public function mount(): void
    {
        $this->authorize('view roles');
    }

    // ── Data ──────────────────────────────────────────────────────────────

    /** @return array<string, mixed> */
    public function with(): array
    {
        return [
            'roles' => Role::with('permissions')->orderBy('name')->get(),
            'groupedPermissions' => Permission::orderBy('name')
                ->get()
                ->groupBy(fn (Permission $p) => explode(' ', $p->name)[1] ?? 'general'),
        ];
    }

    // ── Actions ───────────────────────────────────────────────────────────

    public function openCreate(): void
    {
        $this->authorize('create roles');
        $this->resetForm();
        $this->showForm = true;
    }

    public function openEdit(int $roleId): void
    {
        $this->authorize('edit roles');

        $role = Role::with('permissions')->findOrFail($roleId);
        $this->editingRoleId = $role->id;
        $this->name = $role->name;
        $this->selectedPermissions = $role->permissions
            ->pluck('id')
            ->map(fn ($id) => (int) $id)
            ->toArray();
        $this->showForm = true;
    }

    public function save(): void
    {
        $this->authorize($this->editingRoleId ? 'edit roles' : 'create roles');

        $this->validate([
            'name' => ['required', 'string', 'min:2', 'max:50'],
            'selectedPermissions' => ['array'],
            'selectedPermissions.*' => ['integer', 'exists:permissions,id'],
        ]);

        if ($this->editingRoleId) {
            /** @var Role $role */
            $role = Role::findOrFail($this->editingRoleId);

            abort_if(
                $role->name === 'super-admin' && $this->name !== $role->name,
                403,
                'The super-admin role name cannot be changed.'
            );

            $role->update(['name' => $this->name]);
            $role->syncPermissions($this->selectedPermissions);

            $this->success("Role \"{$role->name}\" updated successfully.");
        } else {
            $role = Role::create(['name' => $this->name, 'guard_name' => 'web']);
            $role->syncPermissions($this->selectedPermissions);

            $this->success("Role \"{$role->name}\" created successfully.");
        }

        $this->resetForm();
    }

    public function delete(int $roleId): void
    {
        $this->authorize('delete roles');

        $role = Role::findOrFail($roleId);

        abort_if(
            in_array($role->name, ['super-admin', 'admin', 'user']),
            403,
            'Built-in roles cannot be deleted.'
        );

        $roleName = $role->name;
        $role->delete();

        $this->warning("Role \"{$roleName}\" deleted.");
        unset($this->roles);
    }

    public function cancel(): void
    {
        $this->resetForm();
    }

    // ── Helpers ───────────────────────────────────────────────────────────

    private function resetForm(): void
    {
        $this->name = '';
        $this->selectedPermissions = [];
        $this->editingRoleId = null;
        $this->showForm = false;
        $this->resetValidation();
    }
};
