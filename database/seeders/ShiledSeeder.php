<?php

namespace Database\Seeders;

use BezhanSalleh\FilamentShield\Support\Utils;
use Illuminate\Database\Seeder;
use Spatie\Permission\PermissionRegistrar;

class ShiledSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        $rolesWithPermissions = '[{"name":"super_admin","guard_name":"web",
        "permissions":[
        "view_company", "view_any_company", "create_company",  "update_company","delete_company", "delete_any_company",
        "view_role", "view_any_role", "create_role","update_role","delete_role","delete_any_role" ,
        "view_any_post", "view_post", "create_post", "update_post", "delete_post", "force_delete_post",
        "view_any_category", "view_category", "create_category", "update_category", "delete_category",
        "view_user","view_any_user","create_user","update_user","delete_user","delete_any_user", "page_EditProfile","widget_ExampleChart"
        ]},
        {"name":"filament_user","guard_name":"web",
        "permissions":[
        "view_any_company","create_company","view_company", "update_company", "delete_company", "delete_any_company",
        "view_any_post", "view_post", "create_post","update_post", "delete_post", "restore_post",
        "view_any_category", "view_category", "create_category", "update_category", "delete_category",
        "page_EditProfile","widget_ExampleChart"]}]';
        $directPermissions = '{
            "0":{"name":"view_authentication::log","guard_name":"web"},
            "1":{"name":"view_any_authentication::log","guard_name":"web"},
            "2":{"name":"create_authentication::log","guard_name":"web"},
            "3":{"name":"update_authentication::log","guard_name":"web"},
            "4":{"name":"delete_authentication::log","guard_name":"web"},
            "5":{"name":"delete_any_authentication::log","guard_name":"web"},
            "12":{"name":"view_exception","guard_name":"web"},
            "13":{"name":"view_any_exception","guard_name":"web"},
            "14":{"name":"create_exception","guard_name":"web"},
            "15":{"name":"update_exception","guard_name":"web"},
            "16":{"name":"delete_exception","guard_name":"web"},
            "17":{"name":"delete_any_exception","guard_name":"web"},
            "37":{"name":"page_Themes","guard_name":"web"},
            "39":{"name":"widget_ExampleChart","guard_name":"web"},
        }';

        static::makeRolesWithPermissions($rolesWithPermissions);
        static::makeDirectPermissions($directPermissions);

        $this->command->info('Shield Seeding Completed.');
    }
    protected static function makeRolesWithPermissions(string $rolesWithPermissions): void
    {
        if (! blank($rolePlusPermissions = json_decode($rolesWithPermissions, true))) {
            /** @var Model $roleModel */
            $roleModel = Utils::getRoleModel();
            /** @var Model $permissionModel */
            $permissionModel = Utils::getPermissionModel();

            foreach ($rolePlusPermissions as $rolePlusPermission) {
                $role = $roleModel::firstOrCreate([
                    'name' => $rolePlusPermission['name'],
                    'guard_name' => $rolePlusPermission['guard_name'],
                ]);

                if (! blank($rolePlusPermission['permissions'])) {
                    $permissionModels = collect($rolePlusPermission['permissions'])
                        ->map(fn ($permission) => $permissionModel::firstOrCreate([
                            'name' => $permission,
                            'guard_name' => $rolePlusPermission['guard_name'],
                        ]))
                        ->all();

                    $role->syncPermissions($permissionModels);
                }
            }
        }
    }
    public static function makeDirectPermissions(string $directPermissions): void
    {
        if (! blank($permissions = json_decode($directPermissions, true))) {
            /** @var Model $permissionModel */
            $permissionModel = Utils::getPermissionModel();

            foreach ($permissions as $permission) {
                if ($permissionModel::whereName($permission)->doesntExist()) {
                    $permissionModel::create([
                        'name' => $permission['name'],
                        'guard_name' => $permission['guard_name'],
                    ]);
                }
            }
        }
    }
}
