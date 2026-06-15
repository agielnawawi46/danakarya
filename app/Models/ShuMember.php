<?php

namespace App\Models;

use App\Models\Traits\Tenantable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ShuMember extends Model
{
    use Tenantable;

    protected $fillable = [
        'organization_id',
        'shu_id',
        'user_id',
        'amount',
        'modal_amount',
        'member_amount',
        'status',
        'distributed_at',
        'distribution_method',
        'taken_at',
    ];

    protected function casts(): array
    {
        return [
            'distributed_at' => 'datetime',
            'taken_at' => 'datetime',
        ];
    }

    public function shu(): BelongsTo
    {
        return $this->belongsTo(Shu::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function organization(): BelongsTo
    {
        return $this->belongsTo(Organization::class);
    }
}
