<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $role = Role::query()->updateOrCreate(['name' => 'admin']);
        $cordinator = Role::query()->updateOrCreate(['name' => 'coordinator']);
        $role2 = Role::query()->updateOrCreate(['name' => 'super_admin']);
        $permissions = Permission::all()->pluck('name')->toArray();
        $role->givePermissionTo($permissions);
        $role2->givePermissionTo($permissions);

        $admin = User::factory()->create([
            'name' => 'Admin Main',
            'email' => 'admin@gmail.com',
        ]);

        $coordinator = User::factory()->create([
            'name' => 'Coordinator Main',
            'email' => 'cord@gmail.com',
        ]);

        $coordinator->assignRole($cordinator);
        $admin->assignRole('admin');

        $s_admin = User::factory()->create([
            'name' => 'super-ad Main',
            'email' => 'superadmin@gmail.com',
        ]);

        $s_admin->assignRole('super_admin');

        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Create roles
        $roles = ['registrar', 'coordinater'];

        foreach ($roles as $role) {
            Role::firstOrCreate(['name' => $role, 'guard_name' => 'web']);
        }

        // Create default super admin
        $admin = User::firstOrCreate(
            ['email' => 'admin@uict.ac.ug'],
            [
                'name'      => 'System Administrator',
                'password'  => Hash::make('Admin@1234'),
                'is_active' => true,
            ]
        );

        $admin->syncRoles(['super_admin']);

        $this->command->info('Roles created: ' . implode(', ', $roles));
        $this->command->info('Admin created: admin@uict.ac.ug / Admin@1234');
        $this->command->warn('Change the admin password immediately after first login.');

    }
}
