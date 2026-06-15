<?php

namespace App\Models\Scopes;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Scope;
use Illuminate\Support\Facades\Log;

class OrganizationScope implements Scope
{
    public function apply(Builder $builder, Model $model): void
    {
        $orgId = config('app.current_organization_id');

        if ($orgId) {
            $builder->where($model->getTable() . '.organization_id', $orgId);
        } elseif (! app()->runningInConsole()) {
            Log::warning('Tenant context tidak tersedia saat mengakses: ' . $model->getTable());
        }
    }
}
