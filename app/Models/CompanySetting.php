<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CompanySetting extends Model
{
    protected $fillable = ['company_name', 'logo_path', 'address', 'phone', 'email', 'whatsapp_number', 'invoice_footer', 'terms_conditions', 'integrations'];

    protected $casts = ['integrations' => 'array'];
}
