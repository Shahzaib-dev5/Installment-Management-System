<?php

namespace App\Http\Controllers;

use App\Models\RecoveryOfficer;
use App\Models\Salesman;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StaffController extends Controller
{
    public function index(): View
    {
        return view('staff.index', [
            'salesmen' => Salesman::latest()->paginate(10, ['*'], 'salesmen'),
            'officers' => RecoveryOfficer::latest()->paginate(10, ['*'], 'officers'),
        ]);
    }

    public function storeSalesman(Request $request): RedirectResponse
    {
        Salesman::create($request->validate([
            'name' => ['required', 'string', 'max:255'],
            'cnic' => ['required', 'string', 'max:20', 'unique:salesmen,cnic'],
            'phone' => ['required', 'string', 'max:30'],
            'email' => ['nullable', 'email'],
            'address' => ['nullable', 'string'],
            'commission_percentage' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'status' => ['required', 'in:active,inactive'],
        ]));

        return back()->with('success', 'Salesman saved.');
    }

    public function storeOfficer(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'cnic' => ['required', 'string', 'max:20', 'unique:recovery_officers,cnic'],
            'phone' => ['required', 'string', 'max:30'],
            'email' => ['nullable', 'email'],
            'address' => ['nullable', 'string'],
            'assigned_areas' => ['nullable', 'string'],
            'status' => ['required', 'in:active,inactive'],
        ]);
        $data['assigned_areas'] = array_filter(array_map('trim', explode(',', $data['assigned_areas'] ?? '')));
        RecoveryOfficer::create($data);

        return back()->with('success', 'Recovery officer saved.');
    }
}
