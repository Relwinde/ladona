<?php
namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Seeder;
use Spatie\Permission\PermissionRegistrar;

class PermissionSeeder extends Seeder
{
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $permissions = collect([
            'users.view', 'users.create', 'users.update', 'users.delete',
            'categories.view', 'categories.create', 'categories.update', 'categories.delete',
            'products.view', 'products.create', 'products.update', 'products.delete',
            'roles.view', 'roles.create', 'roles.update', 'roles.delete',
            'orders.view', 'orders.update', 'stock.update',
            'delivery_addresses.view', 'delivery_addresses.create',
            'delivery_addresses.update', 'delivery_addresses.delete',
            'announcements.view', 'announcements.create', 'announcements.update', 'announcements.delete',
            'coupons.view', 'coupons.create', 'coupons.update', 'coupons.delete',
        ])->map(fn(string $name) => Permission::findOrCreate($name, 'web'));

        $admin = Role::findOrCreate('Super Admin', 'web');
        $admin->syncPermissions($permissions);

        Role::findOrCreate('Client', 'web');

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }
}
