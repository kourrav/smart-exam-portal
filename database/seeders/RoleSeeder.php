<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
         // Clear cached roles and permissions to avoid caching issues
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Create Roles with consistent lowercase kebab-case names
        $superAdmin = Role::create(['name' => 'super-admin']);
        $manager = Role::create(['name' => 'manager']);
        $student = Role::create(['name' => 'student']);

        // Create Permissions
        $permissions = [
            'user-list',
            'user-create',
            'user-edit',
            'user-delete',
            'student-list',
            'student-create',
            'student-edit',
            'student-delete',
        ];

        foreach ($permissions as $permission) {
            Permission::create(['name' => $permission]);
        }

        // Assign all permissions to Super Admin
        $superAdmin->givePermissionTo(Permission::all());

        // Assign limited permissions to Manager
        $manager->givePermissionTo([
            'user-list',
            'student-list',
            'student-create',
            'student-edit',
        ]);

        // Create Super Admin User
        $superAdminUser = User::create([
            'name' => 'Super Admin',
            'email' => 'admin@admin.com',
            'password' => Hash::make('password'),
            'is_active' => true,
        ]);

        $superAdminUser->assignRole($superAdmin);

        // Create Manager User
        $managerUser = User::create([
            'name' => 'Manager',
            'email' => 'manager@admin.com',
            'password' => Hash::make('password'),
            'is_active' => true,
        ]);

        $managerUser->assignRole($manager);

        // Create Manager User
        $studentUser = User::create([
            'name' => 'Student',
            'email' => 'student@yopmail.com',
            'password' => Hash::make('password'),
            'is_active' => true,
        ]);

        $studentUser->assignRole($student);
    }
}