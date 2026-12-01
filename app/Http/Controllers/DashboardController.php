<?php

namespace App\Http\Controllers;

use App\Models\Bill;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $allBills = Bill::query()
            ->withSum('lineItems as line_items_total', 'amount')
            ->latest()
            ->get();

        $bills = $allBills->take(3);

        $grandTotal = (float) $allBills->sum('line_items_total');

        return view('dashboard', compact('bills', 'grandTotal'));
    }
}