<?php

// namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
// use Illuminate\Database\Seeder;
// use App\Models\User;
// use Illuminate\Database\Seeder;
// use Spatie\Permission\Models\Permission;
// use Spatie\Permission\Models\Role;
// use Spatie\Permission\PermissionRegistrar;

// class RolePermissionSeeder extends Seeder
// {
//     /**
//      * Run the database seeds.
//      */
//     public function run(): void
//     {
//         // Reset cached roles and permissions
//         app()[PermissionRegistrar::class]->forgetCachedPermissions();

//         // 1. Create permissions
//         $permissions = [
//             'posts.view',
//             'posts.create',
//             'posts.edit',
//             'posts.delete',
//         ];

//         foreach ($permissions as $permission) {
//             Permission::findOrCreate($permission, 'web');
//         }

//         // 2. Create roles and assign permissions
//         $editorRole = Role::findOrCreate('editor', 'web');
//         $editorRole->syncPermissions(['posts.view', 'posts.create', 'posts.edit']);

//         $adminRole = Role::findOrCreate('admin', 'web');
//         $adminRole->syncPermissions(Permission::all());

//         // 3. Assign a role to an existing user
//         $adminUser = User::firstWhere('email', 'kees.hessels@gmail.com');
//         $adminUser?->assignRole('admin');
//     }
// }
