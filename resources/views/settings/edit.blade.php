@extends('layouts.app')
@section('title', 'Company Settings')
@section('content')
<form class="card p-3" method="post" action="{{ route('settings.update') }}">@csrf @method('put')
<div class="row g-3">
@foreach(['company_name'=>'Company Name','phone'=>'Phone','email'=>'Email','whatsapp_number'=>'WhatsApp Number'] as $field=>$label)<div class="col-md-6"><label class="form-label">{{ $label }}</label><input class="form-control" name="{{ $field }}" value="{{ old($field, $settings->$field) }}"></div>@endforeach
<div class="col-12"><label class="form-label">Address</label><textarea class="form-control" name="address">{{ old('address', $settings->address) }}</textarea></div>
<div class="col-12"><label class="form-label">Invoice Footer</label><textarea class="form-control" name="invoice_footer">{{ old('invoice_footer', $settings->invoice_footer) }}</textarea></div>
<div class="col-12"><label class="form-label">Terms & Conditions</label><textarea class="form-control" name="terms_conditions" rows="5">{{ old('terms_conditions', $settings->terms_conditions) }}</textarea></div>
<div class="col-md-6"><label class="form-label">WhatsApp Cloud API Token</label><input class="form-control" name="whatsapp_token" value="{{ $settings->integrations['whatsapp_cloud_api_token'] ?? '' }}"></div>
<div class="col-md-6"><label class="form-label">SMS API Key</label><input class="form-control" name="sms_api_key" value="{{ $settings->integrations['sms_api_key'] ?? '' }}"></div>
<div class="col-12"><button class="btn btn-primary">Save Settings</button></div>
</div>
</form>
@endsection
