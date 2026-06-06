<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Invoice;
use App\Models\Product;
use App\Models\RecoveryOfficer;
use App\Models\Sale;
use App\Models\Salesman;
use App\Services\ActivityLogger;
use App\Services\InstallmentScheduleService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class SaleController extends Controller
{
    public function index(Request $request): View
    {
        $sales = Sale::with('customer', 'salesman', 'recoveryOfficer', 'items.product')
            ->when($request->search, fn ($query, $search) => $query->where('agreement_number', 'like', "%{$search}%")->orWhereHas('customer', fn ($q) => $q->where('name', 'like', "%{$search}%")))
            ->latest()
            ->paginate(15);

        return view('sales.index', compact('sales'));
    }

    public function create(): View
    {
        return view('sales.create', [
            'customers' => Customer::orderBy('name')->get(),
            'products' => Product::where('status', 'available')->where('stock_quantity', '>', 0)->orderBy('name')->get(),
            'salesmen' => Salesman::where('status', 'active')->orderBy('name')->get(),
            'officers' => RecoveryOfficer::where('status', 'active')->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request, InstallmentScheduleService $schedule, ActivityLogger $logger): RedirectResponse
    {
        $data = $request->validate([
            'customer_id' => ['nullable', 'exists:customers,id'],
            'customer.name' => ['required_without:customer_id', 'nullable', 'string', 'max:255'],
            'customer.cnic' => ['required_without:customer_id', 'nullable', 'string', 'max:20', 'unique:customers,cnic'],
            'customer.mobile_number' => ['required_without:customer_id', 'nullable', 'string', 'max:30'],
            'customer.complete_address' => ['required_without:customer_id', 'nullable', 'string'],
            'customer.city' => ['required_without:customer_id', 'nullable', 'string', 'max:100'],
            'product_id' => ['required', 'exists:products,id'],
            'salesman_id' => ['nullable', 'exists:salesmen,id'],
            'recovery_officer_id' => ['nullable', 'exists:recovery_officers,id'],
            'sale_date' => ['required', 'date'],
            'product_price' => ['required', 'numeric', 'min:1'],
            'down_payment' => ['required', 'numeric', 'min:0'],
            'installment_type' => ['required', 'in:daily,weekly,monthly'],
            'installment_amount' => ['required', 'numeric', 'min:1'],
            'number_of_installments' => ['required', 'integer', 'min:1'],
            'first_due_date' => ['required', 'date'],
            'due_day' => ['nullable', 'integer', 'between:1,31'],
            'fine_enabled' => ['nullable', 'boolean'],
            'fine_type' => ['nullable', 'in:fixed,percentage'],
            'fine_value' => ['nullable', 'numeric', 'min:0'],
            'grace_period_days' => ['nullable', 'integer', 'min:0'],
            'notes' => ['nullable', 'string'],
        ]);

        $sale = DB::transaction(function () use ($request, $data, $schedule) {
            $customerId = $data['customer_id'] ?? null;
            if (! $customerId) {
                $customer = Customer::create(array_merge($data['customer'], [
                    'created_by' => $request->user()->id,
                    'status' => 'active',
                ]));
                $customerId = $customer->id;
            }

            $product = Product::lockForUpdate()->findOrFail($data['product_id']);
            $remaining = max(0, $data['product_price'] - $data['down_payment']);
            $sale = Sale::create([
                'customer_id' => $customerId,
                'salesman_id' => $data['salesman_id'] ?? null,
                'recovery_officer_id' => $data['recovery_officer_id'] ?? null,
                'created_by' => $request->user()->id,
                'agreement_number' => 'AGR-'.now()->format('Ymd').'-'.str_pad((string) (Sale::count() + 1), 5, '0', STR_PAD_LEFT),
                'contract_number' => 'CON-'.now()->format('YmdHis'),
                'sale_date' => $data['sale_date'],
                'product_price' => $data['product_price'],
                'down_payment' => $data['down_payment'],
                'remaining_balance' => $remaining,
                'installment_type' => $data['installment_type'],
                'installment_amount' => $data['installment_amount'],
                'number_of_installments' => $data['number_of_installments'],
                'first_due_date' => $data['first_due_date'],
                'due_day' => $data['due_day'] ?? null,
                'fine_enabled' => $request->boolean('fine_enabled'),
                'fine_type' => $data['fine_type'] ?? null,
                'fine_value' => $data['fine_value'] ?? 0,
                'grace_period_days' => $data['grace_period_days'] ?? 0,
                'notes' => $data['notes'] ?? null,
            ]);

            $sale->items()->create([
                'product_id' => $product->id,
                'quantity' => 1,
                'unit_price' => $data['product_price'],
                'total_price' => $data['product_price'],
            ]);

            $product->decrement('stock_quantity');
            if ($product->stock_quantity <= 1) {
                $product->update(['status' => 'sold']);
            }

            $schedule->createForSale($sale);
            Invoice::create([
                'sale_id' => $sale->id,
                'invoice_number' => 'INV-'.now()->format('Ymd').'-'.$sale->id,
                'invoice_date' => now(),
                'total_amount' => $sale->product_price,
                'qr_payload' => route('sales.show', $sale),
                'barcode_value' => $sale->agreement_number,
            ]);

            return $sale;
        });

        $logger->log('sale.created', $sale, [], $sale->toArray());

        return redirect()->route('sales.show', $sale)->with('success', 'Sale, invoice, and installment schedule generated.');
    }

    public function show(Sale $sale): View
    {
        $sale->load('customer.guarantors', 'items.product.images', 'installments', 'recoveries.recoveryOfficer', 'invoice', 'salesman', 'recoveryOfficer');

        return view('sales.show', compact('sale'));
    }
}
