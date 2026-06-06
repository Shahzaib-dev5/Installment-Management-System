<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Installment;
use App\Models\Product;
use App\Models\Recovery;
use App\Models\Sale;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $today = today();
        $monthStart = now()->startOfMonth();

        $stats = [
            'products' => Product::count(),
            'customers' => Customer::count(),
            'active_installments' => Installment::where('status', 'unpaid')->count(),
            'overdue_installments' => Installment::where('status', 'unpaid')->whereDate('due_date', '<', $today)->count(),
            'recovery_today' => Recovery::whereDate('recovery_date', $today)->sum('amount_received'),
            'monthly_recovery' => Recovery::whereDate('recovery_date', '>=', $monthStart)->sum('amount_received'),
            'pending_amount' => Installment::where('status', '!=', 'paid')->sum('amount'),
            'sales_total' => Sale::sum('product_price'),
        ];

        $salesGraph = Sale::latest('sale_date')->get()
            ->groupBy(fn ($sale) => $sale->sale_date->format('Y-m'))
            ->map(fn ($rows) => $rows->sum('product_price'))
            ->take(12);
        $recoveryGraph = Recovery::latest('recovery_date')->get()
            ->groupBy(fn ($recovery) => $recovery->recovery_date->format('Y-m'))
            ->map(fn ($rows) => $rows->sum(fn ($row) => $row->amount_received + $row->fine_collected))
            ->take(12);
        $upcoming = Installment::with('sale.customer')
            ->where('status', 'unpaid')
            ->whereDate('due_date', '>=', $today)
            ->orderBy('due_date')
            ->limit(10)
            ->get();

        return view('dashboard', compact('stats', 'salesGraph', 'recoveryGraph', 'upcoming'));
    }
}
