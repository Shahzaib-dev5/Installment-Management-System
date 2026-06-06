<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Reminder extends Model
{
    protected $fillable = ['sale_id', 'installment_id', 'channel', 'type', 'message', 'scheduled_at', 'sent_at', 'status', 'response'];

    protected $casts = ['scheduled_at' => 'datetime', 'sent_at' => 'datetime', 'response' => 'array'];

    public function sale(): BelongsTo
    {
        return $this->belongsTo(Sale::class);
    }

    public function installment(): BelongsTo
    {
        return $this->belongsTo(Installment::class);
    }
}
