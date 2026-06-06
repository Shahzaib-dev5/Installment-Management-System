@extends('layouts.app')
@section('title', 'Invoice '.$sale->invoice?->invoice_number)
@section('content')
<div class="no-print mb-3"><button onclick="window.print()" class="btn btn-primary">Print / Save PDF</button></div>
<div class="document-page shadow-sm">
<div class="d-flex justify-content-between border-bottom pb-3 mb-3"><div><h1 class="h3">{{ $company?->company_name ?? 'IMS Finance' }}</h1><p>{{ $company?->address }}<br>{{ $company?->phone }} | {{ $company?->email }}</p></div><div class="text-end"><h2 class="h4">Invoice</h2><p>{{ $sale->invoice?->invoice_number }}<br>{{ $sale->invoice?->invoice_date?->format('d M Y') }}</p></div></div>
<div class="row"><div class="col"><h3 class="h6">Customer Information</h3><p>{{ $sale->customer->name }}<br>{{ $sale->customer->cnic }}<br>{{ $sale->customer->mobile_number }}</p></div><div class="col"><h3 class="h6">Recovery Officer</h3><p>{{ $sale->recoveryOfficer?->name }}<br>{{ $sale->recoveryOfficer?->phone }}</p></div></div>
<table class="table"><thead><tr><th>Product Details</th><th>Qty</th><th>Amount</th></tr></thead><tbody>@foreach($sale->items as $item)<tr><td>{{ $item->product->name }} {{ $item->product->brand }} {{ $item->product->model }}</td><td>{{ $item->quantity }}</td><td>Rs {{ number_format($item->total_price) }}</td></tr>@endforeach</tbody></table>
<div class="row"><div class="col"><h3 class="h6">Installment Plan</h3><p>{{ str($sale->installment_type)->title() }} | {{ $sale->number_of_installments }} installments | Rs {{ number_format($sale->installment_amount) }}</p></div><div class="col text-end"><p>Down Payment: Rs {{ number_format($sale->down_payment) }}<br>Remaining Amount: Rs {{ number_format($sale->remaining_balance) }}</p></div></div>
<div class="d-flex justify-content-between mt-5"><div>QR: {{ $sale->invoice?->qr_payload }}</div><div>Barcode: || {{ $sale->invoice?->barcode_value }} ||</div></div>
<div class="row mt-5 text-center"><div class="col border-top pt-2">Customer Signature</div><div class="col border-top pt-2">Authorized Signature</div></div>
<p class="small text-secondary mt-4">{{ $company?->invoice_footer }}</p>
</div>
@endsection
