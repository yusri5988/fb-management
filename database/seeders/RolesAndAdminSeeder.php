<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolesAndAdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        $permissions = [
            'manage products',
            'manage stock',
            'manage sales orders',
            'manage delivery orders',
            'manage sales register',
            'manage expenses',
            'manage accounting',
            'view dashboard',
        ];

        foreach ($permissions as $permission) {
            Permission::findOrCreate($permission, 'web');
        }

        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        $permissionModels = Permission::query()
            ->where('guard_name', 'web')
            ->whereIn('name', $permissions)
            ->get();

        $adminRole = Role::findOrCreate('admin', 'web');
        $warehouseRole = Role::findOrCreate('warehouse', 'web');
        $financeRole = Role::findOrCreate('finance', 'web');

        $adminRole->syncPermissions($permissionModels);
        $warehouseRole->syncPermissions($permissionModels->whereIn('name', [
            'manage products',
            'manage stock',
            'manage sales orders',
            'manage delivery orders',
            'view dashboard',
        ]));
        $financeRole->syncPermissions($permissionModels->whereIn('name', [
            'manage sales register',
            'manage expenses',
            'manage accounting',
            'view dashboard',
        ]));

        $admin = User::updateOrCreate(
            ['email' => 'admin@frenzybite.local'],
            [
                'name' => 'FrenzyBite Admin',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ]
        );

        $admin->assignRole('admin');
    }
}
