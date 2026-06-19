<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $permissions = [
            'manage products', 'manage pricing', 'manage orders', 'manage rfqs',
            'manage users', 'manage promotions', 'manage content', 'manage tickets',
            'view analytics', 'view audit logs',
            'place orders', 'create rfqs', 'view dealer pricing',
            'bulk upload orders', 'manage territory', 'onboard dealers', 'request stock',
        ];

        foreach ($permissions as $name) {
            Permission::findOrCreate($name);
        }

        $customer = Role::findOrCreate('customer');
        $customer->syncPermissions(['place orders', 'create rfqs']);

        $dealer = Role::findOrCreate('dealer');
        $dealer->syncPermissions([
            'place orders', 'create rfqs', 'view dealer pricing', 'bulk upload orders',
        ]);

        $distributor = Role::findOrCreate('distributor');
        $distributor->syncPermissions([
            'place orders', 'create rfqs', 'view dealer pricing',
            'manage territory', 'onboard dealers', 'request stock',
        ]);

        $admin = Role::findOrCreate('admin');
        $admin->syncPermissions(Permission::all());
    }
}
