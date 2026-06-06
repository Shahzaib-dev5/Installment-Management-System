<?php

namespace App\Http\Controllers;

use App\Models\Installment;
use App\Models\Recovery;
use App\Models\Sale;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        $from = $request->filled('from') ? $request->date('from') : now()->startOfMonth();
        $to = $request->filled('to') ? $request->date('to') : now();

        $sales = Sale::with('customer', 'salesman', 'items.product')->whereBetween('sale_date', [$from, $to])->get();
        $recoveries = Recovery::with('sale.customer', 'recoveryOfficer')->whereBetween('recovery_date', [$from, $to])->get();
        $defaulters = Installment::with('sale.customer', 'sale.recoveryOfficer')
            ->where('status', '!=', 'paid')
            ->whereDate('due_date', '<', today())
            ->orderBy('due_date')
            ->get();

        $summary = [
            'sales' => $sales->sum('product_price'),
            'down_payments' => $sales->sum('down_payment'),
            'recovery' => $recoveries->sum('amount_received'),
            'fine' => $recoveries->sum('fine_collected'),
            'profit' => $sales->sum(fn ($sale) => $sale->items->sum(fn ($item) => $item->unit_price - ($item->product?->purchase_price ?? 0))),
        ];

        return view('reports.index', compact('sales', 'recoveries', 'defaulters', 'summary', 'from', 'to'));
    }

    public function export(Request $request)
    {
        $rows = Recovery::with('sale.customer', 'recoveryOfficer')->latest('recovery_date')->get();
        $csv = "Receipt,Customer,Officer,Date,Amount,Fine\n";
        foreach ($rows as $row) {
            $csv .= implode(',', [
                $row->receipt_number,
                $row->sale->customer->name,
                $row->recoveryOfficer?->name,
                $row->recovery_date->format('Y-m-d'),
                $row->amount_received,
                $row->fine_collected,
            ])."\n";
        }

        return response($csv, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="recovery-report.csv"',
        ]);
    }
}
