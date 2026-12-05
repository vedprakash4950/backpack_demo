<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolePermissionUserSeeder extends Seeder
{
    public function run(): void
    {
        // Seeding should not require the configured database cache table to exist.
        config(['permission.cache.store' => 'array']);
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $guard = 'backpack';
        $permissionNames = [
            'category.list', 'category.create', 'category.update', 'category.delete',
            'product.list', 'product.create', 'product.update', 'product.delete',
            'collection.list', 'collection.create', 'collection.update', 'collection.delete',
            'user.list', 'user.create', 'user.update', 'user.delete',
            'role.list', 'role.create', 'role.update', 'role.delete',
            'permission.list', 'permission.create', 'permission.update', 'permission.delete',
            'product_variant.list', 'product_variant.create', 'product_variant.update', 'product_variant.delete',
        ];

        $permissions = collect($permissionNames)->mapWithKeys(fn (string $name) => [
            $name => Permission::firstOrCreate(['name' => $name, 'guard_name' => $guard]),
        ]);

        $rolePermissions = [
            'Super Admin' => $permissionNames,
            'Product Manager' => [
                'category.list', 'category.create', 'category.update',
                'product.list', 'product.create', 'product.update',
                'collection.list', 'collection.create', 'collection.update',
                'product_variant.list', 'product_variant.create', 'product_variant.update',
            ],
            'Viewer' => ['category.list', 'product.list', 'collection.list', 'product_variant.list',],
        ];

        foreach ($rolePermissions as $roleName => $names) {
            $role = Role::firstOrCreate(['name' => $roleName, 'guard_name' => $guard]);
            $role->syncPermissions($permissions->only($names)->values());
        }

        // Set SEEDER_DEFAULT_PASSWORD in .env to override this local-development default.
        $password = (string) env('SEEDER_DEFAULT_PASSWORD', 'password');

        $users = [
            ['name' => 'Admin', 'email' => 'admin@yopmail.com', 'role' => 'Super Admin'],
            ['name' => 'Product Manager', 'email' => 'product@yopmail.com', 'role' => 'Product Manager'],
            ['name' => 'Viewer', 'email' => 'viewer@yopmail.com', 'role' => 'Viewer'],
        ];

        foreach ($users as $attributes) {
            $user = User::firstOrCreate(
                ['email' => $attributes['email']],
                ['name' => $attributes['name'], 'password' => Hash::make($password)],
            );

            $user->syncRoles([$attributes['role']]);
        }

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }
}
