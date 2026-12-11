<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        $permissions = [
            
            'branches' => [
                'branches-view', 'branches-create', 'branches-update', 'branches-delete'
            ],

            'rooms' => [
                'rooms-view', 'rooms-create', 'rooms-update', 'rooms-delete'
            ],

            'role' => [
                'role-view', 'role-create', 'role-update', 'role-delete'
            ],

            'permission' => [
                'permission-view', 'permission-create', 'permission-update', 'permission-delete'
            ],

            'therapist-types' => [
                'therapist-types-view', 'therapist-types-create', 'therapist-types-update', 'therapist-types-delete'
            ],

            'extra-services' => [
                'extra-services-view', 'extra-services-create', 'extra-services-update', 'extra-services-delete'
            ],

            'admin' => [
                'admin-view', 'admin-create', 'admin-update', 'admin-delete'
            ],

            'customer' => [
                'customer-view', 'customer-create', 'customer-update', 'customer-delete'
            ],

            'therapists' => [
                'therapists-view', 'therapists-create', 'therapists-update', 'therapists-delete'
            ],
            
            'products' => [
                'products-view', 'products-create', 'products-update', 'products-delete'
            ],
            
            // Custom class permissions
            'invoice' => [
                'invoice-view', 'invoice-detail'
            ],

            'report' => [
                'report-view'
            ],

            'add-prepaid-amount' => [
                'add-prepaid-amount'
            ],

            'check-bill' => [
                'check-bill'
            ],

            'excel-export' => [
                'excel-export'
            ],

            'room-management' => [
                'room-management'
            ],

            'room-assign' => [
                'room-assign'
            ]

            // 'daily-room-records' => [
            //     'daily-room-records-view', 'daily-room-records-create', 'daily-room-records-update', 'daily-room-records-delete'
            // ],

            // 'branches-view', 'branches-create', 'branches-update', 'branches-delete',

            //  'rooms-view', 'rooms-create', 'rooms-update', 'rooms-delete',

            // 'role-view', 'role-create', 'role-update', 'role-delete',
            
            // 'permission-view', 'permission-create', 'permission-update', 'permission-delete',

            //  'therapist-types-view', 'therapist-types-create', 'therapist-types-update', 'therapist-types-delete',

            // 'extra-services-view', 'extra-services-create', 'extra-services-update', 'extra-services-delete',

            // 'admin-view', 'admin-create', 'admin-update', 'admin-delete',
            
            // 'customer-view', 'customer-create', 'customer-update', 'customer-delete',
            
            // 'therapists-view', 'therapists-create', 'therapists-update', 'therapists-delete',
            
            // 'products-view', 'products-create', 'products-update', 'products-delete',
         


           
            
          
            
            // 'daily-room-records-view', 'daily-room-records-create', 'daily-room-records-update', 'daily-room-records-delete',
            
            // custom class
            // 'invoice-view',
            
            // 'report-view', 
            
            // 'add-prepaid-amount', 'check-bill', 'excel-export', 'room-management', 'room-assign', 
            ];

        foreach ($permissions as $group => $permissions) {
            
            foreach ($permissions as $permission) {
                Permission::firstOrCreate(['name' => $permission, 'group_name' => $group, 'guard_name' => 'web']);
            }
        }



        // $Super_admin = Role::firstOrCreate(['name' => 'super-admin']);
        $admin = Role::firstOrCreate(['name' => 'admin']);
        $staff = Role::firstOrCreate(['name' => 'staff']);
        $customer = Role::firstOrCreate(['name' => 'customer']);

        $admin->givePermissionTo(Permission::all());






    }
}