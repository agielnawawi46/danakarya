<?php

namespace App\Services;

use App\Models\Organization;

class TenantService
{
    private static ?Organization $currentOrganization = null;
    private static ?int $currentOrganizationId = null;

    public static function getOrganization(): ?Organization
    {
        return self::$currentOrganization ?? config('app.current_organization');
    }

    public static function getOrganizationId(): ?int
    {
        return self::$currentOrganizationId ?? config('app.current_organization_id');
    }

    public static function setCurrentOrganization(Organization $organization): void
    {
        self::$currentOrganization = $organization;
        self::$currentOrganizationId = (int) $organization->id;
        app()->instance(Organization::class, $organization);
    }

    public static function clear(): void
    {
        self::$currentOrganization = null;
        self::$currentOrganizationId = null;
    }
}
