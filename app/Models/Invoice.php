<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Invoice extends Model
{
    protected $fillable = ['sale_id', 'invoice_number', 'invoice_date', 'total_amount', 'pdf_path', 'qr_payload', 'barcode_value', 'status'];

    protected $casts = ['invoice_date' => 'date'];

    public function sale(): BelongsTo
    {
        return $this->belongsTo(Sale::class);
    }
}
