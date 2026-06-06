@extends('layouts.app')
@section('title', 'Create Sale')
@section('content')
<form class="card p-3" method="post" action="{{ route('sales.store') }}">
@csrf
<div class="row g-3">
    <div class="col-12"><h2 class="h6">Customer Selection</h2></div>
    <div class="col-md-6"><label class="form-label">Select Existing Customer</label><select name="customer_id" class="form-select"><option value="">Create new customer below</option>@foreach($customers as $customer)<option value="{{ $customer->id }}">{{ $customer->name }} - {{ $customer->cnic }}</option>@endforeach</select></div>
    <div class="col-md-6"><label class="form-label">Product From Inventory</label><select name="product_id" class="form-select" required>@foreach($products as $product)<option value="{{ $product->id }}" data-price="{{ $product->sale_price }}">{{ $product->name }} - Rs {{ number_format($product->sale_price) }}</option>@endforeach</select></div>
    <div class="col-md-3"><input class="form-control" name="customer[name]" placeholder="New Customer Name"></div><div class="col-md-3"><input class="form-control" name="customer[cnic]" placeholder="CNIC"></div><div class="col-md-3"><input class="form-control" name="customer[mobile_number]" placeholder="Mobile"></div><div class="col-md-3"><input class="form-control" name="customer[city]" placeholder="City"></div>
    <div class="col-12"><textarea class="form-control" name="customer[complete_address]" placeholder="Complete Address"></textarea></div>
    <div class="col-12"><h2 class="h6 mt-2">Installment Setup</h2></div>
    <div class="col-md-3"><label class="form-label">Sale Date</label><input class="form-control" type="date" name="sale_date" value="{{ date('Y-m-d') }}" required></div>
    <div class="col-md-3"><label class="form-label">Product Price</label><input class="form-control" type="number" step="0.01" name="product_price" required></div>
    <div class="col-md-3"><label class="form-label">Down Payment</label><input class="form-control" type="number" step="0.01" name="down_payment" value="0" required></div>
    <div class="col-md-3"><label class="form-label">Installment Type</label><select class="form-select" name="installment_type" required><option value="daily">Daily</option><option value="weekly">Weekly</option><option value="monthly" selected>Monthly</option></select></div>
    <div class="col-md-3"><label class="form-label">Installment Amount</label><input class="form-control" type="number" step="0.01" name="installment_amount" required></div>
    <div class="col-md-3"><label class="form-label">Number of Installments</label><input class="form-control" type="number" name="number_of_installments" required></div>
    <div class="col-md-3"><label class="form-label">First Due Date</label><input class="form-control" type="date" name="first_due_date" required></div>
    <div class="col-md-3"><label class="form-label">Due Day</label><input class="form-control" type="number" name="due_day" min="1" max="31"></div>
    <div class="col-md-4"><label class="form-label">Salesman</label><select class="form-select" name="salesman_id"><option value="">None</option>@foreach($salesmen as $salesman)<option value="{{ $salesman->id }}">{{ $salesman->name }}</option>@endforeach</select></div>
    <div class="col-md-4"><label class="form-label">Recovery Officer</label><select class="form-select" name="recovery_officer_id"><option value="">None</option>@foreach($officers as $officer)<option value="{{ $officer->id }}">{{ $officer->name }}</option>@endforeach</select></div>
    <div class="col-md-4"><label class="form-label">Fine Enabled</label><select class="form-select" name="fine_enabled"><option value="0">No</option><option value="1">Yes</option></select></div>
    <div class="col-md-4"><label class="form-label">Fine Type</label><select class="form-select" name="fine_type"><option value="">None</option><option value="fixed">Fixed Fine</option><option value="percentage">Percentage Fine</option></select></div>
    <div class="col-md-4"><label class="form-label">Fine Value</label><input class="form-control" type="number" step="0.01" name="fine_value" value="0"></div>
    <div class="col-md-4"><label class="form-label">Grace Period Days</label><input class="form-control" type="number" name="grace_period_days" value="0"></div>
    <div class="col-12"><label class="form-label">Notes</label><textarea class="form-control" name="notes"></textarea></div>
    <div class="col-12"><button class="btn btn-primary">Submit Sale and Generate Invoice</button></div>
</div>
</form>
@endsection
