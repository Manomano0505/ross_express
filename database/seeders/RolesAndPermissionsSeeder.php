<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

class RolesAndPermissionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $permissions = [
            'deliveries.view_all',
            'deliveries.view_own',
            'deliveries.create',
            'deliveries.assign',
            'deliveries.update_status',
            'deliveries.confirm_otp',
            'deliveries.cancel',
            'deliveries.export',

            'courier_applications.view',
            'courier_applications.approve',
            'courier_applications.reject',

            'couriers.view',
            'couriers.activate',
            'couriers.deactivate',

            'notifications.resend_payment_link',
        ];

        foreach ($permissions as $p) Permission::firstOrCreate(['name' => $p]);

        $super = Role::firstOrCreate(['name' => 'SuperAdmin']);
        $admin = Role::firstOrCreate(['name' => 'Admin']);
        $support = Role::firstOrCreate(['name' => 'Support']);
        $courier = Role::firstOrCreate(['name' => 'Courier']);
        $client = Role::firstOrCreate(['name' => 'Client']);

        //super permissions
        $super->syncPermissions(Permission::all());

        //admin permissions
        $admin->syncPermissions([
            'deliveries.view_all','deliveries.assign','deliveries.update_status','deliveries.cancel','deliveries.export',
            'courier_applications.view','courier_applications.approve','courier_applications.reject',
            'couriers.view','couriers.activate','couriers.deactivate',
            'notifications.resend_payment_link',
        ]);

        //support permission
        $support->syncPermissions([
            'deliveries.view_all','deliveries.cancel',
            'courier_applications.view',
            'couriers.view',
            'notifications.resend_payment_link',
        ]);

        //courier permissions
        $courier->syncPermissions([
            'deliveries.view_own','deliveries.update_status','deliveries.confirm_otp',
        ]);

        //client permissions
        $client->syncPermissions([
            'deliveries.create','deliveries.view_own','deliveries.cancel',
        ]);
    }
}
