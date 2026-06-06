<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Recovery extends Model
{
    protected $fillable = ['sale_id', 'installment_id', 'recovery_officer_id', 'received_by', 'receipt_number', 'amount_received', 'fine_collected', 'recovery_date', 'payment_method', 'notes'];

    protected $casts = ['recovery_date' => 'date'];

    public function sale(): BelongsTo
    {
        return $this->belongsTo(Sale::class);
    }

    public function installment(): BelongsTo
    {
        return $this->belongsTo(Installment::class);
    }

    public function recoveryOfficer(): BelongsTo
    {
        return $this->belongsTo(RecoveryOfficer::class);
    }
}
