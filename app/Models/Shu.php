<?php

namespace App\Models;

use App\Models\Traits\Tenantable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Shu extends Model
{
    use Tenantable;

    protected $table = 'shu';

    protected $fillable = [
        'organization_id',
        'year',
        'total_income',
        'total_expenses',
        'total_amount',
        'distributed_amount',
        'remaining_amount',
        'status',
        'notes',
        'calculated_at',
    ];

    protected function casts(): array
    {
        return [
            'calculated_at' => 'datetime',
        ];
    }

    public function members(): HasMany
    {
        return $this->hasMany(ShuMember::class);
    }

    public function organization(): BelongsTo
    {
        return $this->belongsTo(Organization::class);
    }
}
