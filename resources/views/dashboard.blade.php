@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')
<div class="row g-3 mb-4">
    @foreach([
        'Total Products' => $stats['products'],
        'Total Customers' => $stats['customers'],
        'Active Installments' => $stats['active_installments'],
        'Overdue Installments' => $stats['overdue_installments'],
        'Total Recovery Today' => 'Rs '.number_format($stats['recovery_today']),
        'Monthly Recovery' => 'Rs '.number_format($stats['monthly_recovery']),
        'Pending Amount' => 'Rs '.number_format($stats['pending_amount']),
        'Sales Total' => 'Rs '.number_format($stats['sales_total']),
    ] as $label => $value)
    <div class="col-xl-3 col-md-6"><div class="card metric p-3"><div class="text-secondary small">{{ $label }}</div><div class="fs-4 fw-bold">{{ $value }}</div></div></div>
    @endforeach
</div>
<div class="row g-3">
    <div class="col-lg-7"><div class="card p-3"><h2 class="h6">Sales Graph</h2><canvas id="salesChart" height="140"></canvas></div></div>
    <div class="col-lg-5"><div class="card p-3"><h2 class="h6">Recovery Graph</h2><canvas id="recoveryChart" height="140"></canvas></div></div>
    <div class="col-12">
        <div class="card p-3">
            <h2 class="h6">Upcoming Due Installments</h2>
            <div class="table-responsive"><table class="table table-hover">
                <thead><tr><th>Customer</th><th>Due Date</th><th>Amount</th><th>Status</th><th></th></tr></thead>
                <tbody>@forelse($upcoming as $installment)<tr><td>{{ $installment->sale->customer->name }}</td><td>{{ $installment->due_date->format('d M Y') }}</td><td>Rs {{ number_format($installment->amount) }}</td><td><span class="badge text-bg-warning">{{ $installment->status }}</span></td><td><a href="{{ route('sales.show', $installment->sale) }}" class="btn btn-sm btn-outline-primary">Open</a></td></tr>@empty<tr><td colspan="5">No upcoming dues.</td></tr>@endforelse</tbody>
            </table></div>
        </div>
    </div>
</div>
@endsection
@push('scripts')
<script>
new Chart(document.getElementById('salesChart'), { type: 'line', data: { labels: @json($salesGraph->keys()), datasets: [{ label: 'Sales', data: @json($salesGraph->values()), borderColor: '#0f766e', tension: .3 }] } });
new Chart(document.getElementById('recoveryChart'), { type: 'bar', data: { labels: @json($recoveryGraph->keys()), datasets: [{ label: 'Recovery', data: @json($recoveryGraph->values()), backgroundColor: '#2563eb' }] } });
</script>
@endpush
