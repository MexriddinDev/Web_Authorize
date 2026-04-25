<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        $permissions = [
            'dashboard.view',
            'courses.view',
            'courses.create',
            'courses.update',
            'courses.delete',
            'users.view',
            'users.update',
            'tokens.create',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate([
                'name' => $permission,
                'guard_name' => 'web',
            ]);
        }

        $student = Role::firstOrCreate([
            'name' => 'student',
            'guard_name' => 'web',
        ]);

        $teacher = Role::firstOrCreate([
            'name' => 'teacher',
            'guard_name' => 'web',
        ]);

        $admin = Role::firstOrCreate([
            'name' => 'admin',
            'guard_name' => 'web',
        ]);

        $student->syncPermissions([
            'dashboard.view',
            'courses.view',
        ]);

        $teacher->syncPermissions([
            'dashboard.view',
            'courses.view',
            'courses.create',
            'courses.update',
            'courses.delete',
            'tokens.create',
        ]);

        $admin->syncPermissions(Permission::all());

        $adminUser = User::updateOrCreate(
            ['email' => 'mekkinuriddinov@gmail.com'],
            [
                'name' => 'System Admin',
                'phone' => '998901234567',
                'password' => Hash::make('Admin12345!'),
                'status' => 'active',
                'email_verified_at' => now(),
            ]
        );

        $adminUser->syncRoles(['admin']);
    }
}
