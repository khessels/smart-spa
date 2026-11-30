<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolePermissionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        // create permissions
        $permissions = config('constants.permissions');

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        $roles = config('constants.roles');
        foreach ($roles as $role) {
            $roleModel = Role::firstOrCreate(['name' => $role['name']]);
            $roleModel->syncPermissions($role['permissions']);
        }
        // this can be done as separate statements
        //        $role = Role::create(['name' => 'filler']);
        //        $role->givePermissionTo(['access-machines']);

        //        // or may be done by chaining
        //        $role = Role::create(['name' => 'moderator'])
        //            ->givePermissionTo(['publish articles', 'unpublish articles']);

        //        $role = Role::create(['name' => 'super-admin']);
        //        $role->givePermissionTo(Permission::all());
    }
}
