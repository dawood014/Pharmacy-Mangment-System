<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class PharmacyPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        if (!Schema::hasTable('permissions') || !Schema::hasTable('roles')) {
            return;
        }

        $names = [
            'medicine-generics-index', 'medicine-generics-add', 'medicine-generics-edit', 'medicine-generics-delete',
            'pharma-manufacturers-index', 'pharma-manufacturers-add', 'pharma-manufacturers-edit',
            'medicine-batches-index', 'medicine-batches-edit',
            'expiry-management-index',
            'patients-index', 'patients-add', 'patients-edit',
            'doctors-index', 'doctors-add', 'doctors-edit',
            'prescriptions-index', 'prescriptions-add', 'prescriptions-edit', 'prescriptions-verify',
            'pharmacy-settings',
            'legacy-stock-reconcile',
        ];

        foreach ($names as $name) {
            $permissionId = DB::table('permissions')->where('name', $name)->value('id');
            if (!$permissionId) {
                $permissionId = DB::table('permissions')->insertGetId([
                    'name' => $name,
                    'guard_name' => 'web',
                ]);
            }

            foreach ([1, 2] as $roleId) {
                if (!DB::table('roles')->where('id', $roleId)->exists()) {
                    continue;
                }
                $exists = DB::table('role_has_permissions')
                    ->where('role_id', $roleId)
                    ->where('permission_id', $permissionId)
                    ->exists();
                if (!$exists) {
                    DB::table('role_has_permissions')->insert([
                        'permission_id' => $permissionId,
                        'role_id' => $roleId,
                    ]);
                }
            }
        }
    }
}