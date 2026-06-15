<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolesAndPermissionsService
{
    private const CACHE_KEY = 'roles_seeded';
    private const CACHE_TTL = 86400;

    private const REQUIRED_ROLES = ['super_admin', 'admin', 'anggota', 'pengurus', 'pengawas'];

    private const PERMISSIONS = [
        'manage-organization', 'manage-users', 'manage-payrolls', 'manage-settings',
        'view-savings', 'view-loans', 'view-installments', 'view-shu', 'manage-profile',
        'manage-savings-transactions', 'manage-loans', 'input-installments', 'view-daily-reports', 'view-monitoring-data',
        'audit-loans', 'audit-savings', 'view-members-data', 'view-installment-recaps', 'view-shu-reports',
        'manage-coa', 'manage-journal', 'view-buku-besar', 'view-neraca-saldo', 'view-laba-rugi',
    ];

    public static function isSeeded(): bool
    {
        return Cache::remember(self::CACHE_KEY, self::CACHE_TTL, function () {
            return Role::where('guard_name', 'web')
                ->whereIn('name', self::REQUIRED_ROLES)
                ->count() === count(self::REQUIRED_ROLES);
        });
    }

    public static function seed(): void
    {
        app()->make(PermissionRegistrar::class)->forgetCachedPermissions();

        foreach (self::PERMISSIONS as $permission) {
            Permission::findOrCreate($permission, 'web');
        }

        $superAdmin = Role::findOrCreate('super_admin', 'web');
        $superAdmin->givePermissionTo(Permission::all());

        $admin = Role::findOrCreate('admin', 'web');
        $admin->givePermissionTo([
            'manage-organization', 'manage-users', 'manage-payrolls', 'manage-settings',
        ]);

        $anggota = Role::findOrCreate('anggota', 'web');
        $anggota->givePermissionTo([
            'view-savings', 'view-loans', 'view-installments', 'view-shu', 'manage-profile',
        ]);

        $pengurus = Role::findOrCreate('pengurus', 'web');
        $pengurus->givePermissionTo([
            'manage-savings-transactions', 'manage-loans', 'input-installments', 'view-daily-reports', 'view-monitoring-data',
            'manage-coa', 'manage-journal', 'view-buku-besar', 'view-neraca-saldo', 'view-laba-rugi',
        ]);

        $pengawas = Role::findOrCreate('pengawas', 'web');
        $pengawas->givePermissionTo([
            'audit-loans', 'audit-savings', 'view-members-data', 'view-installment-recaps', 'view-shu-reports',
        ]);

        app()->make(PermissionRegistrar::class)->forgetCachedPermissions();

        Cache::put(self::CACHE_KEY, true, self::CACHE_TTL);
    }
}
