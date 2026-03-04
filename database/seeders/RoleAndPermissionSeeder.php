<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Schema;

class RoleAndPermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Schema::disableForeignKeyConstraints();

        \DB::table('role_has_permissions')->truncate();
        \DB::table('model_has_roles')->truncate();
        \DB::table('model_has_permissions')->truncate();
        \DB::table('roles')->truncate();
        \DB::table('permissions')->truncate();

        Schema::enableForeignKeyConstraints();

        // Create Role
        $roleSuperAdmin = Role::create([
            'name' => 'Super Admin',
            'guard_name' => 'web',
        ]);

        // $roleUser       = Role::create(['name' => 'user', 'guard_name' => 'admin']);

        // Permission List In Array
        $permissions = [
            // dashboard
            [
                'group_name' => 'dashboard',
                'permissions' => [
                    'dashboard',
                ],
            ],
            // User
            [
                'group_name' => 'user',
                'permissions' => [
                    'user.list',
                    'user.create',
                    'user.edit',
                    'user.delete',
                    'user.profile',
                    'user.profile.update',
                ],
            ],
            [
                'group_name' => 'destination',
                'permissions' => [
                    'destination.list',
                    'destination.create',
                    'destination.edit',
                    'destination.delete',
                    'destination.status',
                ],
            ],
            [
                'group_name' => 'branch',
                'permissions' => [
                    'branch.list',
                    'branch.create',
                    'branch.edit',
                    'branch.delete',
                    'branch.status',
                ],
            ],
            [
                'group_name' => 'profile',
                'permissions' => [
                    'profile.view',
                    'profile.edit',
                ],
            ],
            // Role
            [
                'group_name' => 'role',
                'permissions' => [
                    'role.list',
                    'role.create',
                    'role.edit',
                    'role.delete',
                    'role.permissions',
                ],
            ],

            // settings
            [
                'group_name' => 'settings',
                'permissions' => [
                    'general.settings',
                    'slider.update',
                ],
            ],

        ];

        // Assign Permission
        foreach ($permissions as $i => $iValue) {
            $permissionGroup = $iValue['group_name'];
            foreach ($iValue['permissions'] as $j => $jValue) {
                $permission = Permission::create([
                    'guard_name' => 'web',
                    'name' => $iValue['permissions'][$j],
                    'group_name' => $permissionGroup,
                ]);
                $roleSuperAdmin->givePermissionTo($permission);
                $permission->assignRole($roleSuperAdmin);
            }
        }

        $user = User::find(1);
        $roleSuperAdmin = Role::find(1);
        $user->assignRole($roleSuperAdmin);
    }
}