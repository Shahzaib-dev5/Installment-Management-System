<?php

namespace App\Http\Controllers;

use App\Models\Installment;
use App\Models\Recovery;
use App\Models\RecoveryOfficer;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class RecoveryController extends Controller
{
    public function index(Request $request): View
    {
        $installments = Installment::with('sale.customer', 'sale.recoveryOfficer')
            ->where('status', '!=', 'paid')
            ->whereHas('sale', function ($query) use ($request) {
                $query->when($request->filled('officer_id'), fn ($saleQuery) => $saleQuery->where('recovery_officer_id', $request->integer('officer_id')))
                    ->when($request->filled('customer'), function ($saleQuery) use ($request) {
                        $saleQuery->whereHas('customer', fn ($customerQuery) => $customerQuery->where('name', 'like', '%'.$request->customer.'%')
                            ->orWhere('cnic', 'like', '%'.$request->customer.'%')
                            ->orWhere('mobile_number', 'like', '%'.$request->customer.'%'));
                    });
            })
            ->when($request->overdue, fn ($query) => $query->whereDate('due_date', '<', today()))
            ->when($request->user()->hasRole('recovery-officer'), function ($query) use ($request) {
                $query->whereHas('sale.recoveryOfficer', fn ($officerQuery) => $officerQuery->where('user_id', $request->user()->id));
            })
            ->orderBy('due_date')
            ->paginate(20)
            ->withQueryString();

        $officers = RecoveryOfficer::where('status', 'active')->orderBy('name')->get();

        return view('recoveries.index', compact('installments', 'officers'));
    }

    public function store(Request $request, ActivityLogger $logger): RedirectResponse
    {
        $data = $request->validate([
            'installment_id' => ['required', 'exists:installments,id'],
            'amount_received' => ['required', 'numeric', 'min:1'],
            'fine_collected' => ['nullable', 'numeric', 'min:0'],
            'recovery_date' => ['required', 'date'],
            'payment_method' => ['required', 'string', 'max:50'],
            'notes' => ['nullable', 'string'],
        ]);

        $recovery = DB::transaction(function () use ($request, $data) {
            $installment = Installment::lockForUpdate()->with('sale')->findOrFail($data['installment_id']);

            if ($request->user()->hasRole('recovery-officer') && $installment->sale->recoveryOfficer?->user_id !== $request->user()->id) {
                abort(403);
            }

            $remaining = max(0, (float) $installment->amount - (float) $installment->paid_amount);

            if ($remaining <= 0) {
                throw ValidationException::withMessages([
                    'installment_id' => 'This installment is already fully paid.',
                ]);
            }

            if ((float) $data['amount_received'] > $remaining) {
                throw ValidationException::withMessages([
                    'amount_received' => 'Amount received cannot be greater than the remaining balance of Rs '.number_format($remaining, 2).'.',
                ]);
            }

            $recovery = Recovery::create([
                'sale_id' => $installment->sale_id,
                'installment_id' => $installment->id,
                'recovery_officer_id' => $installment->sale->recovery_officer_id,
                'received_by' => $request->user()->id,
                'receipt_number' => 'RCT-'.now()->format('YmdHis').'-'.$installment->id,
                'amount_received' => $data['amount_received'],
                'fine_collected' => $data['fine_collected'] ?? 0,
                'recovery_date' => $data['recovery_date'],
                'payment_method' => $data['payment_method'],
                'notes' => $data['notes'] ?? null,
            ]);

            $paid = $installment->paid_amount + $recovery->amount_received;
            $installment->update([
                'paid_amount' => $paid,
                'fine_paid' => $installment->fine_paid + $recovery->fine_collected,
                'paid_at' => $paid >= $installment->amount ? $recovery->recovery_date : null,
                'status' => $paid >= $installment->amount ? 'paid' : 'partial',
            ]);

            $installment->sale->update([
                'status' => $installment->sale->installments()->where('status', '!=', 'paid')->exists() ? 'active' : 'closed',
            ]);

            return $recovery;
        });

        $logger->log('recovery.created', $recovery, [], $recovery->toArray());

        return redirect()->route('documents.receipt', $recovery)->with('success', 'Payment recorded and receipt generated.');
    }
}
