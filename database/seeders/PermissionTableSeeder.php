<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class PermissionTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        //
        $permissions = [
            'list-users',
            'create-user',
            'edit-user',
            'delete-user',
            'list-categories',
            'create-category',
            'edit-category',
            'delete-category',
            'list-subcategories',
            'create-subcategories',
            'edit-subcategories',
            'delete-subcategories',
            'list-locations',
            'create-location',
            'edit-location',
            'delete-location',
            'list-advert-types',
            'create-advert-type',
            'edit-advert-type',
            'delete-advert-type',
            'list-subscription-packages',
            'create-subscription-package',
            'edit-subscription-package',
            'delete-subscription-package',
            'list-roles',
            'create-role',
            'edit-role',
            'delete-role',
            'list-permissions',
            'create-permission',
            'edit-permission',
            'delete-permission',
            'view-system-management',
            'view-staff-management',
            'list-leads',
            'create-lead',
            'create-business',
            'edit-lead',
            'delete-lead',
            'are-agents',
            'list-activity_logs',
            'list-transactions',
            'delete-image'
        ];

        foreach($permissions as $permission){
            Permission::create(['name' => $permission]);
        }

        $role1 = Role::create(['name' => 'super-admin']);
        $role2 = Role::create(['name'=>'admin']);
        $role2 = Role::create(['name'=>'agent']);
        $role3 = Role::create(['name'=> 'user']);


        $role1->syncPermissions($permissions);


        $user = User::find(1);
        $user->assignRole($role1);

        $user2 = User::find(2);
        $user2->assignRole($role2);


    }
}
