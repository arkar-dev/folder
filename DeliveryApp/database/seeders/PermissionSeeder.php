<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class PermissionSeeder extends Seeder
{
    public function run(): void
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        $permissions = [
            'manage-users',
            'manage-zones',
            'view-analytics',
            'resolve-disputes',

            'manage-menu',
            'accept-orders',
            'update-order-status',
            'view-sales-reports',

            'accept-delivery',
            'update-location',
            'confirm-pickup',
            'confirm-delivery',

            'place-orders',
            'track-orders',
        ];

        foreach ($permissions as $permission) {
            Permission::create(['name' => $permission]);
        }

        // 3. Roles များ သတ်မှတ်ပြီး Permission များ Assign လုပ်ခြင်း [cite: 26, 37]
        $admin = Role::create(['name' => 'admin']);
        $admin->givePermissionTo(Permission::all()); // Admin ကို အကုန်ပေးသည်

        $merchant = Role::create(['name' => 'merchant']);
        $merchant->givePermissionTo(['manage-menu', 'accept-orders', 'update-order-status', 'view-sales-reports']);

        $driver = Role::create(['name' => 'driver']);
        $driver->givePermissionTo(['accept-delivery', 'update-location', 'confirm-pickup', 'confirm-delivery']);

        $customer = Role::create(['name' => 'customer']);
        $customer->givePermissionTo(['place-orders', 'track-orders']);
    }
}
