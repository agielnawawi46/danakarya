<?php

namespace App\Models\Traits;

use App\Models\Scopes\OrganizationScope;

trait Tenantable
{
    public static function bootTenantable(): void
    {
        static::addGlobalScope(new OrganizationScope);

        static::creating(function ($model) {
            if (is_null($model->organization_id)) {
                $orgId = config('app.current_organization_id');
                if ($orgId) {
                    $model->organization_id = $orgId;
                }
            }
        });
    }
}
