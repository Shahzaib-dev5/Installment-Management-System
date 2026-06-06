@extends('layouts.app')
@section('title', $customer->name)
@section('content')
<div class="row g-3">
    <div class="col-lg-4"><div class="card p-3"><h2 class="h6">Customer Information</h2><p class="mb-1"><strong>CNIC:</strong> {{ $customer->cnic }}</p><p class="mb-1"><strong>Phone:</strong> {{ $customer->mobile_number }}</p><p class="mb-1"><strong>City:</strong> {{ $customer->city }}</p><p class="mb-0"><strong>Address:</strong> {{ $customer->complete_address }}</p></div></div>
    <div class="col-lg-8"><div class="card p-3"><h2 class="h6">Guarantor Information</h2><table class="table"><thead><tr><th>Name</th><th>CNIC</th><th>Phone</th><th>Address</th></tr></thead><tbody>@foreach($customer->guarantors as $g)<tr><td>{{ $g->name }}</td><td>{{ $g->cnic }}</td><td>{{ $g->phone_number }}</td><td>{{ $g->address }}</td></tr>@endforeach</tbody></table></div></div>
    <div class="col-12"><div class="card p-3"><h2 class="h6">Sales and Payment History</h2><table class="table"><thead><tr><th>Agreement</th><th>Product</th><th>Amount</th><th>Paid</th><th>Status</th><th></th></tr></thead><tbody>@foreach($customer->sales as $sale)<tr><td>{{ $sale->agreement_number }}</td><td>{{ $sale->items->first()?->product?->name }}</td><td>Rs {{ number_format($sale->product_price) }}</td><td>Rs {{ number_format($sale->recoveries->sum('amount_received')) }}</td><td>{{ $sale->status }}</td><td><a class="btn btn-sm btn-outline-primary" href="{{ route('sales.show', $sale) }}">Open</a></td></tr>@endforeach</tbody></table></div></div>
</div>
@endsection
