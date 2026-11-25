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
        ])->map(fn(string $name) => Permission::findOrCreate($name, 'web'));

        $admin = Role::findOrCreate('Administrateur', 'web');
        $admin->syncPermissions($permissions);

        Role::findOrCreate('Client', 'web');

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }
}
