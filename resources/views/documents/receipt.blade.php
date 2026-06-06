@extends('layouts.app')
@section('title', 'Receipt '.$recovery->receipt_number)
@section('content')
<div class="no-print mb-3"><button onclick="window.print()" class="btn btn-primary">Print / Save PDF</button></div>
<div class="document-page shadow-sm"><div class="d-flex justify-content-between"><h1 class="h3">Payment Receipt</h1><div>{{ $recovery->receipt_number }}</div></div><p>{{ $company?->company_name }} | {{ $company?->phone }}</p><table class="table"><tr><th>Customer</th><td>{{ $recovery->sale->customer->name }}</td></tr><tr><th>Recovery Date</th><td>{{ $recovery->recovery_date->format('d M Y') }}</td></tr><tr><th>Installment Due</th><td>{{ $recovery->installment?->due_date?->format('d M Y') }}</td></tr><tr><th>Amount Received</th><td>Rs {{ number_format($recovery->amount_received) }}</td></tr><tr><th>Fine Collected</th><td>Rs {{ number_format($recovery->fine_collected) }}</td></tr><tr><th>Officer</th><td>{{ $recovery->recoveryOfficer?->name }}</td></tr></table><div class="row mt-5 text-center"><div class="col border-top pt-2">Receiver Signature</div><div class="col border-top pt-2">Customer Signature</div></div></div>
@endsection
