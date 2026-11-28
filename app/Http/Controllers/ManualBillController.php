<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class ManualBillController extends Controller
{
    public function show(): View
    {
        return view('manual-bill');
    }
}