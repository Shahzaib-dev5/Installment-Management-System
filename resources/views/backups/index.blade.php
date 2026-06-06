@extends('layouts.app')
@section('title', 'Data Backup')
@section('content')
<div class="row g-4">
    <div class="col-lg-5">
        <div class="card p-3 h-100">
            <h2 class="h5">Download Backup</h2>
            <p class="text-secondary mb-3">Create a JSON backup of all IMS business data, users, roles, permissions, settings, sales, recoveries, and logs.</p>
            <a class="btn btn-primary" href="{{ route('backups.download') }}">Download All Data</a>
        </div>
    </div>
    <div class="col-lg-7">
        <form class="card p-3 h-100" method="post" action="{{ route('backups.restore') }}" enctype="multipart/form-data">
            @csrf
            <h2 class="h5">Upload & Restore</h2>
            <p class="text-secondary mb-3">Restore from an IMS backup file if records are lost. This replaces the current database records with the uploaded backup.</p>
            <div class="mb-3">
                <label class="form-label">Backup File</label>
                <input class="form-control" type="file" name="backup_file" accept=".json,application/json" required>
            </div>
            <div class="form-check mb-3">
                <input class="form-check-input" type="checkbox" value="1" id="confirmRestore" name="confirm_restore" required>
                <label class="form-check-label" for="confirmRestore">I understand this will replace current IMS data.</label>
            </div>
            <button class="btn btn-danger align-self-start">Restore Backup</button>
        </form>
    </div>
    <div class="col-12">
        <div class="card p-3">
            <h2 class="h5">Included Data</h2>
            <div class="table-responsive">
                <table class="table table-sm mb-0">
                    <thead><tr><th>Table</th><th class="text-end">Records</th></tr></thead>
                    <tbody>
                    @foreach($tables as $table => $count)
                        <tr><td>{{ str_replace('_', ' ', Illuminate\Support\Str::title($table)) }}</td><td class="text-end">{{ number_format($count) }}</td></tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
