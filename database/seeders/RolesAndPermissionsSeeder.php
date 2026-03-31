<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolesAndPermissionsSeeder extends Seeder
{
    /**
     * All permissions grouped by module.
     *
     * @var array<string, list<string>>
     */
    private array $permissions = [
        'users' => [
            'view users',
            'create users',
            'edit users',
            'delete users',
            'assign roles',
        ],
        'roles' => [
            'view roles',
            'create roles',
            'edit roles',
            'delete roles',
            'assign permissions',
        ],
        'settings' => [
            'view settings',
            'edit settings',
        ],
        'dashboard' => [
            'view dashboard',
            'view reports',
        ],
    ];

    public function run(): void
    {
        // Reset cached roles and permissions
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        // Create all permissions
        foreach ($this->permissions as $permissionList) {
            foreach ($permissionList as $permission) {
                Permission::firstOrCreate(['name' => $permission, 'guard_name' => 'web']);
            }
        }

        // --- super-admin ---
        // Gets all permissions automatically via gate-before.
        $superAdmin = Role::firstOrCreate(['name' => 'super-admin', 'guard_name' => 'web']);

        // --- admin ---
        // Gets everything except role/permission management.
        $admin = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        $admin->syncPermissions([
            'view users', 'create users', 'edit users', 'delete users',
            'view roles',
            'view settings', 'edit settings',
            'view dashboard', 'view reports',
        ]);

        // --- user ---
        // Basic access only.
        $user = Role::firstOrCreate(['name' => 'user', 'guard_name' => 'web']);
        $user->syncPermissions([
            'view dashboard',
        ]);
        $admin = User::updateOrCreate([
            'email' => 'admin@mail.com'], [
                'name' => 'admin',
                'email_verified_at' => now(),
                'password' => bcrypt('000000'),
            ]);

        $user = User::updateOrCreate([
            'email' => 'user@mail.com'], [
                'name' => 'user',
                'email_verified_at' => now(),
                'password' => bcrypt('000000'),
            ]);

        // Assign roles
        if ($admin && ! $admin->hasRole('super-admin')) {
            $admin->assignRole('super-admin');
        }
        if ($user && ! $user->hasRole('user')) {
            $user->assignRole('user');
        }

        $this->command->info('Roles and permissions seeded successfully.');
    }
}
