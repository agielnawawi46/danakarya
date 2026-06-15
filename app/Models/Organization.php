<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Cache;

class Organization extends Model
{
    protected $fillable = [
        'name',
        'company_name',
        'email',
        'address',
        'pokok_amount',
        'wajib_amount',
        'bunga_rate',
        'metode',
        'payment_method',
        'payroll_enabled',
        'payroll_date',
        'tgl_tagihan',
        'max_salary_deduction',
        'max_tenor',
        'max_loan_percentage',
        'max_loan_amount',
        'minimum_cash_reserve',
        'require_active_member',
        'shu_savings_allocation',
        'shu_loan_allocation',
        'shu_reserve_allocation',
        'shu_social_allocation',
        'phone',
        'website',
        'logo',
        'bank_name',
        'bank_account_name',
        'bank_account_number',
    ];

    protected $attributes = [
        'payment_method' => 'Potong Gaji',
    ];

    protected function casts(): array
    {
        return [
            'payroll_enabled' => 'boolean',
            'require_active_member' => 'boolean',
            'tgl_tagihan' => 'integer',
            'pokok_amount' => 'decimal:2',
            'wajib_amount' => 'decimal:2',
            'bunga_rate' => 'decimal:2',
            'max_salary_deduction' => 'decimal:2',
            'max_loan_percentage' => 'decimal:2',
            'max_loan_amount' => 'decimal:2',
            'minimum_cash_reserve' => 'decimal:2',
            'shu_savings_allocation' => 'decimal:2',
            'shu_loan_allocation' => 'decimal:2',
            'shu_reserve_allocation' => 'decimal:2',
            'shu_social_allocation' => 'decimal:2',
            'payroll_date' => 'integer',
        ];
    }

    protected static function booted(): void
    {
        static::saved(function ($organization) {
            Cache::forget("organization_{$organization->id}");
        });
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function savings(): HasMany
    {
        return $this->hasMany(Saving::class);
    }

    public function savingsTransactions(): HasMany
    {
        return $this->hasMany(SavingsTransaction::class);
    }

    public function loans(): HasMany
    {
        return $this->hasMany(Loan::class);
    }

    public function installments(): HasMany
    {
        return $this->hasMany(Installment::class);
    }

    public function shuRecords(): HasMany
    {
        return $this->hasMany(Shu::class);
    }

    public function shuMembers(): HasMany
    {
        return $this->hasMany(ShuMember::class);
    }

    public function payrolls(): HasMany
    {
        return $this->hasMany(Payroll::class);
    }

    public function activityLogs(): HasMany
    {
        return $this->hasMany(ActivityLog::class);
    }
}
