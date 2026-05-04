<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $permissions = [
            'manage students',
            'manage fee structures',
            'record payments',
            'cancel payments',
            'view payments',
            'view pending fees',
            'view dashboard',
            'view reports',
        ];

        foreach ($permissions as $name) {
            Permission::findOrCreate($name);
        }

        $admin = Role::findOrCreate('admin');
        $admin->syncPermissions($permissions);

        $accountant = Role::findOrCreate('accountant');
        $accountant->syncPermissions([
            'record payments',
            'view payments',
            'view pending fees',
            'view dashboard',
            'manage fee structures',
        ]);

        $principal = Role::findOrCreate('principal');
        $principal->syncPermissions([
            'view payments',
            'view pending fees',
            'view dashboard',
            'view reports',
        ]);

        $viewer = Role::findOrCreate('viewer');
        $viewer->syncPermissions([
            'view payments',
            'view pending fees',
            'view dashboard',
        ]);
    }
}
