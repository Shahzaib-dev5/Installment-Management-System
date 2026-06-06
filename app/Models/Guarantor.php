<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Guarantor extends Model
{
    use SoftDeletes;

    protected $fillable = ['customer_id', 'name', 'cnic', 'phone_number', 'address', 'occupation', 'monthly_income', 'documents'];

    protected $casts = ['monthly_income' => 'decimal:2', 'documents' => 'array'];

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }
}
