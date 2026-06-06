<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Installment extends Model
{
    protected $fillable = ['sale_id', 'installment_plan_id', 'sequence_number', 'due_date', 'amount', 'fine', 'paid_amount', 'fine_paid', 'paid_at', 'status'];

    protected $casts = ['due_date' => 'date', 'paid_at' => 'date'];

    public function sale(): BelongsTo
    {
        return $this->belongsTo(Sale::class);
    }

    public function plan(): BelongsTo
    {
        return $this->belongsTo(InstallmentPlan::class, 'installment_plan_id');
    }

    public function recoveries(): HasMany
    {
        return $this->hasMany(Recovery::class);
    }
}
