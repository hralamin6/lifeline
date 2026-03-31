<?php

use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

new
#[Title('Dashboard')]
#[Layout('layouts.app')]
class extends Component
{
    public array $stats = [];

    public array $tableHeaders = [];

    public array $recentUsers = [];

    public function mount(): void
    {
        $this->stats = [
            'total_users' => '1,234',
            'active_sessions' => '567',
            'revenue' => 12500,
            'new_signups' => 89,
        ];

        $this->tableHeaders = ['Name', 'Email', 'Role', 'Created'];

        $this->recentUsers = [
            ['John Doe', 'john@example.com', 'Admin', '2026-03-30'],
            ['Jane Smith', 'jane@example.com', 'User', '2026-03-29'],
            ['Bob Wilson', 'bob@example.com', 'User', '2026-03-28'],
            ['Alice Brown', 'alice@example.com', 'Editor', '2026-03-27'],
        ];
    }
};
