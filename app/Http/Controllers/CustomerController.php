<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CustomerController extends Controller
{
    public function index(Request $request): View
    {
        $customers = Customer::withCount('sales')
            ->when($request->search, fn ($query, $search) => $query->where('name', 'like', "%{$search}%")->orWhere('cnic', 'like', "%{$search}%"))
            ->latest()
            ->paginate(15);

        return view('customers.index', compact('customers'));
    }

    public function show(Customer $customer): View
    {
        $customer->load('guarantors', 'sales.items.product', 'sales.installments', 'sales.recoveries');

        return view('customers.show', compact('customer'));
    }

    public function store(Request $request, ActivityLogger $logger): RedirectResponse
    {
        $data = $request->validate($this->rules());
        $data['created_by'] = $request->user()->id;
        $customer = Customer::create($data);
        $this->syncGuarantors($request, $customer);
        $logger->log('customer.created', $customer, [], $customer->toArray());

        return back()->with('success', 'Customer saved successfully.');
    }

    public function update(Request $request, Customer $customer, ActivityLogger $logger): RedirectResponse
    {
        $old = $customer->toArray();
        $data = $request->validate($this->rules($customer->id));
        $customer->update($data);
        $this->syncGuarantors($request, $customer);
        $logger->log('customer.updated', $customer, $old, $customer->fresh()->toArray());

        return back()->with('success', 'Customer updated.');
    }

    public function destroy(Customer $customer, ActivityLogger $logger): RedirectResponse
    {
        $logger->log('customer.deleted', $customer, $customer->toArray(), []);
        $customer->delete();

        return back()->with('success', 'Customer moved to trash.');
    }

    private function rules(?int $customerId = null): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'father_name' => ['nullable', 'string', 'max:255'],
            'cnic' => ['required', 'string', 'max:20', 'unique:customers,cnic,'.($customerId ?? 'NULL').',id'],
            'date_of_birth' => ['nullable', 'date'],
            'mobile_number' => ['required', 'string', 'max:30'],
            'alternate_number' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email'],
            'complete_address' => ['required', 'string'],
            'city' => ['required', 'string', 'max:100'],
            'occupation' => ['nullable', 'string', 'max:255'],
            'monthly_income' => ['nullable', 'numeric', 'min:0'],
            'employer_name' => ['nullable', 'string', 'max:255'],
            'status' => ['nullable', 'string', 'max:50'],
        ];
    }

    private function syncGuarantors(Request $request, Customer $customer): void
    {
        $guarantors = collect($request->input('guarantors', []))
            ->filter(fn ($row) => filled($row['name'] ?? null) && filled($row['cnic'] ?? null))
            ->map(fn ($row) => [
                'name' => $row['name'],
                'cnic' => $row['cnic'],
                'phone_number' => $row['phone_number'] ?? '',
                'address' => $row['address'] ?? '',
                'occupation' => $row['occupation'] ?? null,
                'monthly_income' => $row['monthly_income'] ?? null,
            ]);

        if ($guarantors->isNotEmpty()) {
            $customer->guarantors()->delete();
            $customer->guarantors()->createMany($guarantors->all());
        }
    }
}
