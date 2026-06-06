<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class InstallmentPlan extends Model
{
    protected $fillable = ['sale_id', 'type', 'total_amount', 'down_payment', 'financed_amount', 'installment_amount', 'number_of_installments', 'start_date', 'end_date', 'fine_settings'];

    protected $casts = ['start_date' => 'date', 'end_date' => 'date', 'fine_settings' => 'array'];

    public function sale(): BelongsTo
    {
        return $this->belongsTo(Sale::class);
    }

    public function installments(): HasMany
    {
        return $this->hasMany(Installment::class);
    }
}
