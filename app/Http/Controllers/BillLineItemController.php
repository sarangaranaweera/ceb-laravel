<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBillLineItemRequest;
use App\Models\Bill;
use App\Models\BillLineItem;
use Illuminate\Http\RedirectResponse;

class BillLineItemController extends Controller
{
    public function store(StoreBillLineItemRequest $request, Bill $bill): RedirectResponse
    {
        $bill->lineItems()->create([
            'item_no' => $request->input('item_no'),
            'description' => $request->input('description'),
            'unit' => $request->input('unit'),
            'rate_per_unit' => $request->input('rate_per_unit'),
            'qty' => $request->input('qty'),
            'amount' => $request->input('amount'),
        ]);

        return redirect()
            ->route('bills.edit', $bill)
            ->with('success', 'Line item saved.');
    }

    public function destroy(Bill $bill, BillLineItem $lineItem): RedirectResponse
    {
        abort_unless($lineItem->bill_id === $bill->id, 404);
        abort_unless($lineItem->user_id === $bill->user_id, 404);

        $lineItem->delete();

        return redirect()
            ->route('bills.edit', $bill)
            ->with('success', 'Line item deleted.');
    }
}