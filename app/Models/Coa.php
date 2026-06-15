<?php

namespace App\Models;

use App\Models\Traits\Tenantable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Coa extends Model
{
    use Tenantable;

    protected $table = 'coa';

    protected $fillable = [
        'organization_id',
        'code',
        'name',
        'type',
        'normal_balance',
        'description',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public static function types(): array
    {
        return ['aset', 'kewajiban', 'modal', 'pendapatan', 'biaya'];
    }

    public static function normalBalances(): array
    {
        return ['debit', 'kredit'];
    }

    public function journalEntries(): HasMany
    {
        return $this->hasMany(JournalEntry::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeByType($query, $type)
    {
        return $query->where('type', $type);
    }

    public function saldo()
    {
        $totals = $this->journalEntries()
            ->selectRaw("SUM(CASE WHEN type='debit' THEN amount ELSE 0 END) as total_debit, SUM(CASE WHEN type='kredit' THEN amount ELSE 0 END) as total_kredit")
            ->first();

        $debit = $totals->total_debit ?? 0;
        $kredit = $totals->total_kredit ?? 0;

        if ($this->normal_balance === 'debit') {
            return $debit - $kredit;
        }

        return $kredit - $debit;
    }
}
