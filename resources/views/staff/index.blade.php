@extends('layouts.app')

@section('title', 'Salesman and Recovery Officer Management')

@section('content')
<div class="row g-3">

    <div class="col-lg-6">
        <div class="card p-3">
            <h2 class="h6">Salesmen</h2>

            <form class="row g-2 mb-3" method="POST" action="{{ route('staff.salesmen.store') }}">
                @csrf

                @foreach(['name','cnic','phone','email','address','commission_percentage'] as $f)
                    <div class="col-md-6">
                        <input
                            class="form-control"
                            name="{{ $f }}"
                            placeholder="{{ str($f)->replace('_',' ')->title() }}"
                        >
                    </div>
                @endforeach

                <div class="col-md-6">
                    <select name="status" class="form-select">
                        <option value="active">active</option>
                        <option value="inactive">inactive</option>
                    </select>
                </div>

                <div class="col-md-6">
                    <button class="btn btn-primary w-100">Save</button>
                </div>
            </form>

            <table class="table">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Phone</th>
                        <th>Commission</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($salesmen as $s)
                        <tr>
                            <td>{{ $s->name }}</td>
                            <td>{{ $s->phone }}</td>
                            <td>{{ $s->commission_percentage }}%</td>
                            <td>{{ $s->status }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card p-3">
            <h2 class="h6">Recovery Officers</h2>

            <form class="row g-2 mb-3" method="POST" action="{{ route('staff.officers.store') }}">
                @csrf

                @foreach(['name','cnic','phone','email','address','assigned_areas'] as $f)
                    <div class="col-md-6">
                        <input
                            class="form-control"
                            name="{{ $f }}"
                            placeholder="{{ str($f)->replace('_',' ')->title() }}"
                        >
                    </div>
                @endforeach

                <div class="col-md-6">
                    <select name="status" class="form-select">
                        <option value="active">active</option>
                        <option value="inactive">inactive</option>
                    </select>
                </div>

                <div class="col-md-6">
                    <button class="btn btn-primary w-100">Save</button>
                </div>
            </form>

            <table class="table">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Phone</th>
                        <th>Areas</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($officers as $o)
                        <tr>
                            <td>{{ $o->name }}</td>
                            <td>{{ $o->phone }}</td>
                            <td>{{ implode(', ', $o->assigned_areas ?? []) }}</td>
                            <td>{{ $o->status }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

        </div>
    </div>

</div>
@endsection