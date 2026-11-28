<?php

namespace App\Http\Controllers;

use App\Models\Bill;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $bills = Bill::query()
            ->withSum('lineItems as line_items_total', 'amount')
            ->latest()
            ->get();

        $grandTotal = (float) $bills->sum('line_items_total');

        return view('dashboard', compact('bills', 'grandTotal'));
    }
}