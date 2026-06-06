@extends('layouts.app')
@section('title', 'Sale '.$sale->agreement_number)
@section('content')
<div class="d-flex gap-2 mb-3"><a class="btn btn-outline-primary" href="{{ route('documents.invoice', $sale) }}">Invoice PDF View</a><a class="btn btn-outline-secondary" href="{{ route('documents.agreement', $sale) }}">Agreement</a></div>
<div class="row g-3">
<div class="col-lg-4"><div class="card p-3"><h2 class="h6">Customer Information</h2><p>{{ $sale->customer->name }}<br>{{ $sale->customer->cnic }}<br>{{ $sale->customer->mobile_number }}</p><h2 class="h6">Recovery Officer</h2><p>{{ $sale->recoveryOfficer?->name ?? 'Not assigned' }}</p></div></div>
<div class="col-lg-4"><div class="card p-3"><h2 class="h6">Product Information</h2>@foreach($sale->items as $item)<p>{{ $item->product->name }}<br>{{ $item->product->brand }} {{ $item->product->model }}<br>Rs {{ number_format($item->total_price) }}</p>@endforeach</div></div>
<div class="col-lg-4"><div class="card p-3"><h2 class="h6">Guarantor Information</h2>@foreach($sale->customer->guarantors as $g)<p>{{ $g->name }} - {{ $g->phone_number }}</p>@endforeach</div></div>
<div class="col-lg-6"><div class="card p-3"><h2 class="h6">Installment Schedule</h2><table class="table"><thead><tr><th>#</th><th>Due</th><th>Amount</th><th>Fine</th><th>Status</th></tr></thead><tbody>@foreach($sale->installments as $i)<tr><td>{{ $i->sequence_number }}</td><td>{{ $i->due_date->format('d M Y') }}</td><td>Rs {{ number_format($i->amount) }}</td><td>Rs {{ number_format($i->fine) }}</td><td>{{ $i->status }}</td></tr>@endforeach</tbody></table></div></div>
<div class="col-lg-6"><div class="card p-3"><h2 class="h6">Payment History and Recovery Logs</h2><table class="table"><thead><tr><th>Receipt</th><th>Date</th><th>Amount</th><th>Fine</th><th></th></tr></thead><tbody>@foreach($sale->recoveries as $r)<tr><td>{{ $r->receipt_number }}</td><td>{{ $r->recovery_date->format('d M Y') }}</td><td>Rs {{ number_format($r->amount_received) }}</td><td>Rs {{ number_format($r->fine_collected) }}</td><td><a href="{{ route('documents.receipt', $r) }}">Receipt</a></td></tr>@endforeach</tbody></table></div></div>
<div class="col-12"><div class="card p-3"><h2 class="h6">Notes and Documents</h2><p>{{ $sale->notes ?: 'No notes recorded.' }}</p></div></div>
</div>
@endsection
