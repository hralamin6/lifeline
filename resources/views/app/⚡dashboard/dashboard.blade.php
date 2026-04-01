<div>
    <x-header :title="__('Dashboard')" separator progress-indicator />
{{-- 
    <div class="grid gap-6 lg:grid-cols-4">
        <x-stat title="Total Users" :value="$stats['total_users']" icon="o-users" color="text-primary" />
        <x-stat title="Active Sessions" :value="$stats['active_sessions']" icon="o-arrow-trending-up" color="text-success" />
        <x-stat title="Revenue" :value="'$' . number_format($stats['revenue'])" icon="o-currency-dollar" color="text-warning" />
        <x-stat title="New Signups" :value="$stats['new_signups']" icon="o-user-plus" color="text-info" />
    </div>

    <div class="grid gap-6 mt-6 lg:grid-cols-3">
        <x-card title="Recent Users" class="lg:col-span-2" shadow>
            <x-table :headers="$tableHeaders" :rows="$recentUsers" striped>
                @scope('actions', $user)
                    <x-button icon="o-eye" class="btn-circle btn-ghost btn-xs" wire:navigate />
                @endscope
            </x-table>
        </x-card>

        <x-card title="Quick Actions" shadow>
            <div class="grid gap-3">
                <x-button label="Add User" icon="o-user-plus" class="btn-outline w-full" wire:navigate />
                <x-button label="View Reports" icon="o-chart-bar" class="btn-outline w-full" wire:navigate />
                <x-button label="Settings" icon="o-cog-6-tooth" class="btn-outline w-full" link="{{ route('app.settings') }}" wire:navigate />
            </div>
        </x-card>
    </div>

    <div class="grid gap-6 mt-6 lg:grid-cols-2">
        <x-card title="Activity Chart" shadow>
            <div x-data="{
                labels: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'],
                data: [12, 19, 15, 25, 22, 30, 28],
                init() {
                    this.render()
                },
                render() {
                    const ctx = $refs.chart.getContext('2d')
                    new Chart(ctx, {
                        type: 'line',
                        data: {
                            labels: this.labels,
                            datasets: [{
                                label: 'Activity',
                                data: this.data,
                                borderColor: '#6366f1',
                                backgroundColor: 'rgba(99, 102, 241, 0.1)',
                                fill: true,
                                tension: 0.4
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            plugins: { legend: { display: false } },
                            scales: {
                                y: { beginAtZero: true, grid: { display: false } },
                                x: { grid: { display: false } }
                            }
                        }
                    })
                }
            }">
                <canvas x-ref="chart" class="w-full h-64"></canvas>
            </div>
        </x-card>

        <x-card title="System Status" shadow>
            <div class="space-y-4">
                <div class="flex items-center justify-between">
                    <span class="font-medium">API Status</span>
                    <x-badge value="Operational" class="badge-success" />
                </div>
                <div class="flex items-center justify-between">
                    <span class="font-medium">Database</span>
                    <x-badge value="Healthy" class="badge-success" />
                </div>
                <div class="flex items-center justify-between">
                    <span class="font-medium">Cache</span>
                    <x-badge value="Active" class="badge-success" />
                </div>
                <div class="flex items-center justify-between">
                    <span class="font-medium">Queue</span>
                    <x-badge value="Running" class="badge-info" />
                </div>
            </div>
        </x-card>
    </div> --}}
</div>

@assets
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
@endassets