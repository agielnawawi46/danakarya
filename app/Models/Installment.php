<?php

namespace App\Models;

use App\Models\Traits\Tenantable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Installment extends Model
{
    use Tenantable;

    protected $fillable = [
        'organization_id',
        'loan_id',
        'installment_number',
        'amount',
        'principal',
        'interest',
        'due_date',
        'paid_date',
        'status',
        'fine_amount',
        'payment_reference',
        'payment_method',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'due_date' => 'date',
            'paid_date' => 'date',
        ];
    }

    public function loan(): BelongsTo
    {
        return $this->belongsTo(Loan::class);
    }

    public function organization(): BelongsTo
    {
        return $this->belongsTo(Organization::class);
    }
}
