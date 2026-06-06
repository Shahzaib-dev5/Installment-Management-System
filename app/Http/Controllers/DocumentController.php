<?php

namespace App\Http\Controllers;

use App\Models\CompanySetting;
use App\Models\Recovery;
use App\Models\Sale;
use Illuminate\View\View;

class DocumentController extends Controller
{
    public function invoice(Sale $sale): View
    {
        $sale->load('customer', 'items.product', 'installments', 'invoice', 'recoveryOfficer');
        $company = CompanySetting::first();

        return view('documents.invoice', compact('sale', 'company'));
    }

    public function agreement(Sale $sale): View
    {
        $sale->load('customer.guarantors', 'items.product', 'installments', 'recoveryOfficer');
        $company = CompanySetting::first();

        return view('documents.agreement', compact('sale', 'company'));
    }

    public function receipt(Recovery $recovery): View
    {
        $recovery->load('sale.customer', 'installment', 'recoveryOfficer');
        $company = CompanySetting::first();

        return view('documents.receipt', compact('recovery', 'company'));
    }
}
