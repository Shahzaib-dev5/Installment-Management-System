@extends('layouts.app')
@section('title', 'Recovery Module')
@section('content')
<form class="card p-3 mb-3" method="get" action="{{ route('recoveries.index') }}">
    <div class="row g-2 align-items-end">
        <div class="col-md-4">
            <label class="form-label">Customer</label>
            <input class="form-control" name="customer" value="{{ request('customer') }}" placeholder="Name, CNIC, or mobile">
        </div>
        <div class="col-md-3">
            <label class="form-label">Officer</label>
            <select class="form-select" name="officer_id" @disabled(auth()->user()->hasRole('recovery-officer'))>
                <option value="">All officers</option>
                @foreach($officers as $officer)
                    <option value="{{ $officer->id }}" @selected((string) request('officer_id') === (string) $officer->id)>{{ $officer->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <div class="form-check mb-2">
                <input class="form-check-input" type="checkbox" name="overdue" value="1" id="overdue" @checked(request()->boolean('overdue'))>
                <label class="form-check-label" for="overdue">Overdue only</label>
            </div>
        </div>
        <div class="col-md-3 d-flex gap-2">
            <button class="btn btn-primary" type="submit">Filter</button>
            <a class="btn btn-outline-secondary" href="{{ route('recoveries.index') }}">Reset</a>
        </div>
    </div>
</form>

<div class="card p-3">
    <div class="table-responsive">
        <table class="table datatable">
            <thead>
                <tr>
                    <th>Customer</th>
                    <th>Officer</th>
                    <th>Due Date</th>
                    <th>Amount</th>
                    <th>Paid</th>
                    <th>Remaining</th>
                    <th>Status</th>
                    <th>Collect</th>
                </tr>
            </thead>
            <tbody>
                @foreach($installments as $installment)
                    @php($remaining = max(0, (float) $installment->amount - (float) $installment->paid_amount))
                    <tr>
                        <td>
                            <div class="fw-semibold">{{ $installment->sale->customer->name }}</div>
                            <div class="small text-secondary">{{ $installment->sale->customer->mobile_number }}</div>
                        </td>
                        <td>{{ $installment->sale->recoveryOfficer?->name ?? 'Unassigned' }}</td>
                        <td>{{ $installment->due_date->format('d M Y') }}</td>
                        <td>Rs {{ number_format($installment->amount) }}</td>
                        <td>Rs {{ number_format($installment->paid_amount) }}</td>
                        <td>Rs {{ number_format($remaining) }}</td>
                        <td><span class="badge text-bg-{{ $installment->status === 'partial' ? 'warning' : 'secondary' }}">{{ ucfirst($installment->status) }}</span></td>
                        <td>
                            <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#pay{{ $installment->id }}">Record Payment</button>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    {{ $installments->links() }}
</div>

@foreach($installments as $installment)
    @php($remaining = max(0, (float) $installment->amount - (float) $installment->paid_amount))
    <div class="modal fade" id="pay{{ $installment->id }}" tabindex="-1" aria-labelledby="pay{{ $installment->id }}Label" aria-hidden="true">
        <div class="modal-dialog">
            <form class="modal-content" method="post" action="{{ route('recoveries.store') }}">
                @csrf
                <input type="hidden" name="installment_id" value="{{ $installment->id }}">
                <div class="modal-header">
                    <h5 class="modal-title" id="pay{{ $installment->id }}Label">Collect Installment</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <div class="fw-semibold">{{ $installment->sale->customer->name }}</div>
                        <div class="small text-secondary">Remaining: Rs {{ number_format($remaining, 2) }}</div>
                    </div>
                    <label class="form-label">Amount Received</label>
                    <input class="form-control mb-2" type="number" step="0.01" min="1" max="{{ $remaining }}" name="amount_received" value="{{ number_format($remaining, 2, '.', '') }}" required>
                    <label class="form-label">Fine Collected</label>
                    <input class="form-control mb-2" type="number" step="0.01" min="0" name="fine_collected" value="0">
                    <label class="form-label">Recovery Date</label>
                    <input class="form-control mb-2" type="date" name="recovery_date" value="{{ date('Y-m-d') }}" required>
                    <label class="form-label">Payment Method</label>
                    <select class="form-select mb-2" name="payment_method">
                        <option value="cash">Cash</option>
                        <option value="bank">Bank</option>
                        <option value="easypaisa">Easypaisa</option>
                        <option value="jazzcash">JazzCash</option>
                    </select>
                    <label class="form-label">Notes</label>
                    <textarea class="form-control" name="notes"></textarea>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-primary" type="submit">Generate Receipt</button>
                </div>
            </form>
        </div>
    </div>
@endforeach
@endsection
