<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Customer extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'created_by',
        'name',
        'father_name',
        'cnic',
        'date_of_birth',
        'mobile_number',
        'alternate_number',
        'email',
        'complete_address',
        'city',
        'occupation',
        'monthly_income',
        'employer_name',
        'status',
        'documents',
    ];

    protected $casts = [
        'date_of_birth' => 'date',
        'monthly_income' => 'decimal:2',
        'documents' => 'array',
    ];

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function guarantors(): HasMany
    {
        return $this->hasMany(Guarantor::class);
    }

    public function sales(): HasMany
    {
        return $this->hasMany(Sale::class);
    }
}
