<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        app()->make(PermissionRegistrar::class)->forgetCachedPermissions();

        $permissions = [
            // Admin
            'manage-organization', 'manage-users', 'manage-payrolls', 'manage-settings',
            // Anggota
            'view-savings', 'view-loans', 'view-installments', 'view-shu', 'manage-profile',
            // Pengurus
            'manage-savings-transactions', 'manage-loans', 'input-installments', 'view-daily-reports', 'view-monitoring-data',
            // Pengawas
            'audit-loans', 'audit-savings', 'view-members-data', 'view-installment-recaps', 'view-shu-reports',
            // Accounting
            'manage-coa', 'manage-journal', 'view-buku-besar', 'view-neraca-saldo', 'view-laba-rugi',
        ];

        foreach ($permissions as $permission) {
            Permission::findOrCreate($permission);
        }

        $superAdmin = Role::findOrCreate('super_admin');
        $superAdmin->givePermissionTo(Permission::all());

        $admin = Role::findOrCreate('admin');
        $admin->givePermissionTo([
            'manage-organization', 'manage-users', 'manage-payrolls', 'manage-settings',
        ]);

        $anggota = Role::findOrCreate('anggota');
        $anggota->givePermissionTo([
            'view-savings', 'view-loans', 'view-installments', 'view-shu', 'manage-profile',
        ]);

        $pengurus = Role::findOrCreate('pengurus');
        $pengurus->givePermissionTo([
            'manage-savings-transactions', 'manage-loans', 'input-installments', 'view-daily-reports', 'view-monitoring-data',
            'manage-coa', 'manage-journal', 'view-buku-besar', 'view-neraca-saldo', 'view-laba-rugi',
        ]);

        $pengawas = Role::findOrCreate('pengawas');
        $pengawas->givePermissionTo([
            'audit-loans', 'audit-savings', 'view-members-data', 'view-installment-recaps', 'view-shu-reports',
        ]);
    }
}
