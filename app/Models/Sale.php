<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class Sale extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'customer_id',
        'salesman_id',
        'recovery_officer_id',
        'created_by',
        'agreement_number',
        'contract_number',
        'sale_date',
        'product_price',
        'down_payment',
        'remaining_balance',
        'installment_type',
        'installment_amount',
        'number_of_installments',
        'first_due_date',
        'due_day',
        'fine_enabled',
        'fine_type',
        'fine_value',
        'grace_period_days',
        'status',
        'notes',
    ];

    protected $casts = [
        'sale_date' => 'date',
        'first_due_date' => 'date',
        'fine_enabled' => 'boolean',
        'product_price' => 'decimal:2',
        'down_payment' => 'decimal:2',
        'remaining_balance' => 'decimal:2',
        'installment_amount' => 'decimal:2',
        'fine_value' => 'decimal:2',
    ];

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function salesman(): BelongsTo
    {
        return $this->belongsTo(Salesman::class);
    }

    public function recoveryOfficer(): BelongsTo
    {
        return $this->belongsTo(RecoveryOfficer::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function items(): HasMany
    {
        return $this->hasMany(SaleItem::class);
    }

    public function installmentPlan(): HasOne
    {
        return $this->hasOne(InstallmentPlan::class);
    }

    public function installments(): HasMany
    {
        return $this->hasMany(Installment::class);
    }

    public function recoveries(): HasMany
    {
        return $this->hasMany(Recovery::class);
    }

    public function invoice(): HasOne
    {
        return $this->hasOne(Invoice::class);
    }
}
