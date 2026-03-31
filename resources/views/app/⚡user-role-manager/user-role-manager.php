<?php

use App\Models\User;
use Illuminate\Support\Collection;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;
use Mary\Traits\Toast;
use Spatie\Permission\Models\Role;

new
#[Title('User Role Manager')]
#[Layout('layouts.app')]
class extends Component
{
    use WithPagination, Toast;

    #[Url]
    public string $search = '';

    public ?int $editingUserId = null;

    /** @var list<string> */
    public array $selectedRoles = [];

    // ── Authorization ─────────────────────────────────────────────────────

    public function mount(): void
    {
        $this->authorize('assign roles');
    }

    // ── Actions ───────────────────────────────────────────────────────────

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function openEdit(int $userId): void
    {
        $this->authorize('assign roles');

        /** @var User $user */
        $user = User::with('roles')->findOrFail($userId);
        $this->editingUserId = $user->id;
        $this->selectedRoles = $user->roles->pluck('name')->toArray();
    }

    public function saveRoles(): void
    {
        $this->authorize('assign roles');

        $this->validate([
            'selectedRoles' => ['array'],
            'selectedRoles.*' => ['string', 'exists:roles,name'],
        ]);

        /** @var User $targetUser */
        $targetUser = User::findOrFail($this->editingUserId);

        // Only super-admins may modify other super-admin accounts
        if ($targetUser->hasRole('super-admin') && ! auth()->user()?->hasRole('super-admin')) {
            $this->error('Only super-admins can modify other super-admin accounts.');

            return;
        }

        $targetUser->syncRoles($this->selectedRoles);

        $this->success("Roles updated for {$targetUser->name}.");
        $this->cancelEdit();
    }

    public function cancelEdit(): void
    {
        $this->editingUserId = null;
        $this->selectedRoles = [];
        $this->resetValidation();
    }

    /** @return array<string, mixed> */
    public function with(): array
    {
        return [
            'allRoles' => Role::with('permissions')->orderBy('name')->get(),
            'users' => User::with('roles')
                ->when(
                    $this->search,
                    fn ($q) => $q->where('name', 'like', "%{$this->search}%")
                        ->orWhere('email', 'like', "%{$this->search}%")
                )
                ->latest()
                ->paginate(15),
        ];
    }
};
